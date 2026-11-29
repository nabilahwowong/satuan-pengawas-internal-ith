@php
    $activeProfileSlug = request()->route('slug');
    $dropdownProfiles = $profileMenus ?? \App\Models\ProfileMenu::orderBy('order_num', 'asc')->orderBy('id', 'asc')->get();
@endphp

<div x-show="open"
     x-cloak
     @click.outside="open = false"
     @keydown.escape.window="open = false"
     x-transition.opacity.duration.150ms
     class="absolute left-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black/5 z-50 text-left">
    <div class="py-1">
        @foreach ($dropdownProfiles as $profMenu)
            <a href="{{ route('public.profile.show', $profMenu->slug) }}"
               class="block px-4 py-2 text-sm transition {{ $activeProfileSlug === $profMenu->slug ? 'bg-gray-100 text-indigo-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                {{ $profMenu->title }}
            </a>
        @endforeach
    </div>
</div>
