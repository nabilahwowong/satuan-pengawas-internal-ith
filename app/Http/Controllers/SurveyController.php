<?php

namespace App\Http\Controllers;

use App\Models\ProfileMenu;
use App\Models\ServiceMenu;
use App\Models\Survey;
use App\Models\SurveyAnswer;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class SurveyController extends Controller
{
    // Halaman pengisian survei publik
    public function index()
    {
        $surveys = Survey::where('is_active', true)->with('questions')->get();

        // Data menu publik untuk konsistensi navbar publik (cek keberadaan kolom secara aman)
        $profileMenus = collect();
        if (Schema::hasTable('profile_menus')) {
            $query = ProfileMenu::query();
            if (Schema::hasColumn('profile_menus', 'is_active')) {
                $query->where('is_active', true);
            }
            if (Schema::hasColumn('profile_menus', 'sort_order')) {
                $query->orderBy('sort_order');
            }
            $profileMenus = $query->get();
        }

        $serviceMenus = collect();
        if (Schema::hasTable('service_menus')) {
            $query = ServiceMenu::query();
            if (Schema::hasColumn('service_menus', 'is_active')) {
                $query->where('is_active', true);
            }
            if (Schema::hasColumn('service_menus', 'sort_order')) {
                $query->orderBy('sort_order');
            }
            $serviceMenus = $query->get();
        }

        return view('surveys.index', compact('surveys', 'profileMenus', 'serviceMenus'));
    }

    // Menyimpan respon pengunjung website
    public function store(Request $request, Survey $survey)
    {
        abort_unless((bool) $survey->is_active, 404);

        $survey->load('questions');

        $rules = [
            'respondent_name' => ['nullable', 'string', 'max:255'],
            'visitor_category' => ['required', 'string', 'max:100'],
            'answers' => ['required', 'array'],
        ];

        foreach ($survey->questions as $question) {
            $isRequired = $question->question_type === 'rating_5' || (bool) ($question->is_required ?? false);
            $rules['answers.' . $question->id] = $isRequired ? ['required'] : ['nullable'];
        }

        $validator = Validator::make($request->all(), $rules, [
            'visitor_category.required' => 'Silakan pilih kategori pengunjung terlebih dahulu.',
            'answers.required' => 'Silakan isi penilaian survei terlebih dahulu.',
            'answers.*.required' => 'Mohon lengkapi seluruh pertanyaan penilaian yang wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('surveys.index')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        DB::transaction(function () use ($validated, $survey) {
            $respondentName = filled($validated['respondent_name'] ?? null)
                ? trim($validated['respondent_name'])
                : 'Anonim';
            $visitorCategory = $validated['visitor_category'];

            $responseColumns = Schema::hasTable('survey_responses')
                ? Schema::getColumnListing('survey_responses')
                : [];

            $responsePayload = [];
            if (in_array('survey_id', $responseColumns, true)) {
                $responsePayload['survey_id'] = $survey->id;
            }
            if (in_array('respondent_name', $responseColumns, true)) {
                $responsePayload['respondent_name'] = $respondentName;
            }

            foreach (['respondent_unit', 'visitor_category', 'category', 'respondent_category'] as $col) {
                if (in_array($col, $responseColumns, true)) {
                    $responsePayload[$col] = $visitorCategory;
                    break;
                }
            }

            $response = SurveyResponse::create($responsePayload);

            $answerColumns = Schema::hasTable('survey_answers')
                ? Schema::getColumnListing('survey_answers')
                : [];

            $answersInput = $validated['answers'] ?? [];

            foreach ($survey->questions as $question) {
                if (!array_key_exists($question->id, $answersInput)) {
                    continue;
                }

                $rawVal = $answersInput[$question->id];
                if ($rawVal === null || $rawVal === '') {
                    continue;
                }

                $formattedVal = is_array($rawVal) ? implode(', ', $rawVal) : (string) $rawVal;
                $answerPayload = [];

                if (in_array('response_id', $answerColumns, true)) {
                    $answerPayload['response_id'] = $response->id;
                } elseif (in_array('survey_response_id', $answerColumns, true)) {
                    $answerPayload['survey_response_id'] = $response->id;
                }

                if (in_array('question_id', $answerColumns, true)) {
                    $answerPayload['question_id'] = $question->id;
                } elseif (in_array('survey_question_id', $answerColumns, true)) {
                    $answerPayload['survey_question_id'] = $question->id;
                }

                if (in_array('answer_value', $answerColumns, true)) {
                    $answerPayload['answer_value'] = $formattedVal;
                } elseif (in_array('answer', $answerColumns, true)) {
                    $answerPayload['answer'] = $formattedVal;
                }

                SurveyAnswer::create($answerPayload);
            }
        });

        return redirect()
            ->route('surveys.index')
            ->with('success', 'Terima kasih atas aspirasi dan penilaian Anda terhadap tata kelola kampus ITH.');
    }

    public function results(Request $request)
    {
        $surveys = Survey::orderByDesc('is_active')->orderByDesc('id')->get();
        $selectedSurveyId = $request->query('survey_id');
        $selectedCategory = $request->query('category');

        $responseColumns = Schema::hasTable('survey_responses')
            ? Schema::getColumnListing('survey_responses')
            : [];
        $answerColumns = Schema::hasTable('survey_answers')
            ? Schema::getColumnListing('survey_answers')
            : [];
        $questionColumns = Schema::hasTable('survey_questions')
            ? Schema::getColumnListing('survey_questions')
            : [];

        $categoryCol = null;
        foreach (['respondent_unit', 'visitor_category', 'category', 'respondent_category'] as $col) {
            if (in_array($col, $responseColumns, true)) {
                $categoryCol = $col;
                break;
            }
        }

        $respFkCol = in_array('response_id', $answerColumns, true)
            ? 'response_id'
            : (in_array('survey_response_id', $answerColumns, true) ? 'survey_response_id' : null);

        $questFkCol = in_array('question_id', $answerColumns, true)
            ? 'question_id'
            : (in_array('survey_question_id', $answerColumns, true) ? 'survey_question_id' : null);

        $answerValCol = in_array('answer_value', $answerColumns, true)
            ? 'answer_value'
            : (in_array('answer', $answerColumns, true) ? 'answer' : null);

        $questionTextCol = in_array('question_text', $questionColumns, true)
            ? 'question_text'
            : (in_array('question', $questionColumns, true) ? 'question' : null);

        $questionTypeCol = in_array('question_type', $questionColumns, true)
            ? 'question_type'
            : (in_array('type', $questionColumns, true) ? 'type' : null);

        $responsesQuery = DB::table('survey_responses as sr')
            ->leftJoin('surveys as s', 'sr.survey_id', '=', 's.id')
            ->select(
                'sr.*',
                's.title as survey_title'
            )
            ->orderByDesc('sr.created_at')
            ->orderByDesc('sr.id');

        if ($selectedSurveyId) {
            $responsesQuery->where('sr.survey_id', $selectedSurveyId);
        }

        if ($categoryCol && $selectedCategory) {
            $responsesQuery->where('sr.' . $categoryCol, $selectedCategory);
        }

        $responses = $responsesQuery->get();

        $categories = collect();
        if ($categoryCol) {
            $categories = DB::table('survey_responses')
                ->whereNotNull($categoryCol)
                ->where($categoryCol, '!=', '')
                ->distinct()
                ->orderBy($categoryCol)
                ->pluck($categoryCol);
        }

        $answersByResponse = collect();
        $allNumericRatings = collect();
        $textAspirations = collect();

        if ($responses->isNotEmpty() && $respFkCol && $answerValCol) {
            $responseIds = $responses->pluck('id')->all();

            $answersQuery = DB::table('survey_answers as sa')
                ->whereIn('sa.' . $respFkCol, $responseIds);

            if ($questFkCol) {
                $answersQuery->leftJoin('survey_questions as sq', 'sa.' . $questFkCol, '=', 'sq.id');
            }

            $selectCols = [
                'sa.' . $respFkCol . ' as _response_id',
                'sa.' . $answerValCol . ' as _answer_value',
            ];
            if ($questFkCol) {
                $selectCols[] = 'sa.' . $questFkCol . ' as _question_id';
            }
            if ($questionTextCol) {
                $selectCols[] = 'sq.' . $questionTextCol . ' as _question_text';
            }
            if ($questionTypeCol) {
                $selectCols[] = 'sq.' . $questionTypeCol . ' as _question_type';
            }

            $rawAnswers = $answersQuery->select($selectCols)->get();

            $responseMetaMap = $responses->keyBy('id');

            foreach ($rawAnswers as $ans) {
                $qText = $ans->_question_text ?? ('Pertanyaan #' . ($ans->_question_id ?? '-'));
                $qType = $ans->_question_type ?? null;
                $val = (string) ($ans->_answer_value ?? '');

                $normalized = (object) [
                    'response_id' => $ans->_response_id,
                    'question_id' => $ans->_question_id ?? null,
                    'question_text' => $qText,
                    'question_type' => $qType,
                    'answer_value' => $val,
                ];

                $answersByResponse[$ans->_response_id] = ($answersByResponse[$ans->_response_id] ?? collect())->push($normalized);

                $isNumericRating = ($qType === 'rating_5') || (is_numeric($val) && (float) $val >= 1 && (float) $val <= 5);
                if ($isNumericRating && is_numeric($val)) {
                    $allNumericRatings->push((float) $val);
                } elseif (trim($val) !== '') {
                    $respMeta = $responseMetaMap->get($ans->_response_id);
                    $textAspirations->push((object) [
                        'respondent_name' => $respMeta->respondent_name ?? 'Anonim',
                        'category' => $categoryCol ? ($respMeta->{$categoryCol} ?? '-') : '-',
                        'question_text' => $qText,
                        'answer_value' => $val,
                        'created_at' => $respMeta->created_at ?? null,
                    ]);
                }
            }
        }

        $totalResponses = $responses->count();
        $averageRating = $allNumericRatings->isNotEmpty()
            ? round($allNumericRatings->avg(), 2)
            : null;
        $totalAspirations = $textAspirations->count();

        return view('surveys.results', compact(
            'surveys',
            'selectedSurveyId',
            'selectedCategory',
            'categories',
            'categoryCol',
            'responses',
            'answersByResponse',
            'totalResponses',
            'averageRating',
            'totalAspirations',
            'textAspirations'
        ));
    }
}

