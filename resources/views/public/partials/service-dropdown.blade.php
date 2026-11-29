@php
    $activeSlug = request()->route('slug');
    $dropdownMenus = $serviceMenus ?? \App\Models\ServiceMenu::orderBy('order_num', 'asc')->orderBy('id', 'asc')->get();
@endphp

<div x-show="open"
     x-cloak
     @click.outside="open = false"
     @keydown.escape.window="open = false"
     x-transition.opacity.duration.150ms
     class="absolute left-0 mt-2 w-64 rounded-md shadow-lg bg-white ring-1 ring-black/5 z-50 text-left">
    <div class="py-1">
        @foreach ($dropdownMenus as $menuItem)
            <a href="{{ route('public.service.show', $menuItem->slug) }}"
               class="block px-4 py-2 text-sm transition {{ $activeSlug === $menuItem->slug ? 'bg-gray-100 text-indigo-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                {{ $menuItem->title }}
            </a>
        @endforeach
    </div>
</div>
