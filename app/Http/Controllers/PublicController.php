<?php

namespace App\Http\Controllers;

use App\Models\ActivitySchedule;
use App\Models\Post;
use App\Models\SpiProfile;
use App\Models\WorkProgram;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Halaman Beranda Utama
    public function index()
    {
        $posts = Post::latest()->take(6)->get();
        $schedules = ActivitySchedule::where('end_time', '>=', now())
            ->orderBy('start_time', 'asc')
            ->take(5)
            ->get();
        $programs = WorkProgram::orderBy('order_num', 'asc')->get();

        return view('public.home', compact('posts', 'schedules', 'programs'));
    }

    // Halaman Khusus Visi & Misi
    public function visionMission()
    {
        $profile = SpiProfile::firstOrCreate(['id' => 1]);
        $programs = WorkProgram::orderBy('order_num', 'asc')->get();

        return view('public.vision-mission', compact('profile', 'programs'));
    }

    // Arahkan /program-kerja ke halaman utama Rencana Kerja Tahunan
    public function workPrograms()
    {
        return redirect()->route('public.work-programs.annual');
    }

    // Halaman Submenu Rencana Kerja Tahunan
    public function annualWorkPlan()
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')->get();

        return view('public.annual-work-plan', compact('programs'));
    }

    // Halaman Submenu Cakupan Pengawasan
    public function supervisionScope()
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')->get();

        return view('public.supervision-scope', compact('programs'));
    }

    // Halaman Khusus Masing-Masing Program Kerja (Saat Diklik)
    public function showWorkProgram(WorkProgram $program)
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')->get();

        return view('public.work-program-detail', compact('program', 'programs'));
    }

    public function showPost(Post $post)
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')->get();

        return view('public.post-detail', compact('post', 'programs'));
    }
}
