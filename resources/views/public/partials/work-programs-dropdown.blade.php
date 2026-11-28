@php
    $dropdownPrograms = (isset($programs) && $programs->isNotEmpty())
        ? $programs
        : \App\Models\WorkProgram::orderBy('order_num', 'asc')->get();

    $activeProgram = request()->route('program');
    $activeProgramId = is_object($activeProgram) ? $activeProgram->id : $activeProgram;
@endphp

<div x-show="open"
     x-cloak
     @click.outside="open = false"
     @keydown.escape.window="open = false"
     x-transition.opacity.duration.150ms
     class="absolute left-0 top-full mt-2 w-72 bg-white rounded-2xl border border-slate-200 shadow-xl py-2 z-50 text-left">

    <a href="{{ route('public.work-programs.annual') }}"
       class="block px-4 py-2.5 text-xs font-bold transition {{ request()->routeIs('public.work-programs.annual') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-800 hover:bg-slate-50 hover:text-indigo-700' }}">
        Rencana Kerja Tahunan
    </a>

    <a href="{{ route('public.work-programs.scope') }}"
       class="block px-4 py-2.5 text-xs font-bold transition {{ request()->routeIs('public.work-programs.scope') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-800 hover:bg-slate-50 hover:text-indigo-700' }}">
        Cakupan Pengawasan
    </a>

    <div class="border-t border-slate-100 my-1.5"></div>

    <div class="px-4 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Halaman Program Kerja
    </div>

    <div class="max-h-56 overflow-y-auto py-1">
        @forelse ($dropdownPrograms as $prog)
            @php
                $isCurrent = (string) $activeProgramId === (string) $prog->id;
            @endphp
            <a href="{{ route('public.work-programs.show', $prog) }}"
               class="block px-4 py-2 text-xs transition {{ $isCurrent ? 'bg-indigo-50 text-indigo-700 font-bold' : 'font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-700' }}">
                <span class="font-bold text-indigo-600">#{{ $prog->order_num }}</span>
                <span>— {{ $prog->title }}</span>
            </a>
        @empty
            <span class="block px-4 py-2 text-xs text-slate-400">Belum ada program kerja</span>
        @endforelse
    </div>
</div>
