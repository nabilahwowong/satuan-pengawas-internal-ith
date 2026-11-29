<?php

namespace App\Http\Controllers;

use App\Models\ActivitySchedule;
use App\Models\Post;
use App\Models\ProfileMenu;
use App\Models\ServiceMenu;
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
        $profile = SpiProfile::firstOrCreate(['id' => 1]);
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('public.home', compact(
            'posts',
            'schedules',
            'profile',
            'programs',
            'serviceMenus',
            'profileMenus'
        ));
    }

    // Halaman Khusus Detail Sub-Menu Profil SPI
    public function showProfile(string $slug)
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $menu = ProfileMenu::with('items')->where('slug', $slug)->first();

        if (!$menu) {
            $page = [
                'code' => null,
                'title' => 'Profil SPI',
                'summary' => 'Konten sub menu Profil SPI belum tersedia.',
                'items' => [],
            ];

            return view('public.profile-detail', compact('page', 'programs', 'serviceMenus', 'profileMenus'));
        }

        $page = [
            'code' => $menu->code,
            'title' => $menu->title,
            'summary' => $menu->summary,
            'items' => $menu->items->pluck('content')->values()->all(),
        ];

        return view('public.profile-detail', compact('page', 'programs', 'serviceMenus', 'profileMenus'));
    }

    // Kompatibilitas akses /visi-misi langsung ke sub-menu Visi & Misi
    public function visionMission()
    {
        $firstMenu = ProfileMenu::where('slug', 'visi-misi')->first()
            ?? ProfileMenu::orderBy('order_num', 'asc')->orderBy('id', 'asc')->first();

        if ($firstMenu) {
            return redirect()->route('public.profile.show', $firstMenu->slug);
        }

        return redirect()->route('public.profile.show', 'visi-misi');
    }

    // Arahkan /program-kerja ke halaman utama Rencana Kerja Tahunan
    public function workPrograms()
    {
        return redirect()->route('public.work-programs.annual');
    }

    // Halaman Submenu Rencana Kerja Tahunan
    public function annualWorkPlan()
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('public.annual-work-plan', compact('programs', 'serviceMenus', 'profileMenus'));
    }

    // Halaman Submenu Cakupan Pengawasan
    public function supervisionScope()
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('public.supervision-scope', compact('programs', 'serviceMenus', 'profileMenus'));
    }

    // Halaman Khusus Masing-Masing Bagian Layanan / Rencana Kerja SPI 2026
    public function showService(string $slug)
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $menu = ServiceMenu::with('items')->where('slug', $slug)->firstOrFail();

        if ($menu->sync_work_programs) {
            $items = $programs->map(function ($prog) {
                $desc = $prog->description ? " ({$prog->description})" : '';
                return "{$prog->order_num}. {$prog->title}{$desc}";
            })->values()->all();
        } else {
            $items = $menu->items->pluck('content')->values()->all();
        }

        $page = [
            'code' => $menu->code,
            'title' => $menu->title,
            'summary' => $menu->summary,
            'items' => $items,
        ];

        return view('public.service-detail', compact('page', 'programs', 'serviceMenus', 'profileMenus'));
    }

    // Halaman Khusus Masing-Masing Program Kerja (Saat Diklik)
    public function showWorkProgram(WorkProgram $program)
    {
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('public.service-detail', compact('program', 'programs', 'serviceMenus', 'profileMenus'));
    }

    public function showPost(Post $post)
    {
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('public.post-detail', compact('post', 'serviceMenus', 'profileMenus'));
    }
}
