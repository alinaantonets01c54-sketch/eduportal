@php
    $links = [
        ['home', 'Головна'], ['about', 'Про мене'], ['courses.index', 'Дисципліни'],
        ['resources', 'Ресурси'], ['contacts', 'Контакти'],
    ];
@endphp
<header class="bg-ink text-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="h-3 w-3 rounded-full bg-white"></span>
            <span class="font-serif text-2xl font-bold">EduPortal</span>
            @guest<span class="hidden border-l border-stone-600 pl-3 font-mono text-xs uppercase tracking-[0.2em] text-stone-400 md:inline">Антонець Аліна</span>@endguest
        </a>
        <nav class="flex max-w-full gap-1 overflow-x-auto whitespace-nowrap rounded-full border border-stone-700 p-1" aria-label="Головне меню">
            @foreach ($links as [$name, $label])
                <a href="{{ route($name) }}"
                   class="rounded-full px-3.5 py-1.5 text-sm font-semibold {{ request()->routeIs($name) ? 'bg-paper text-ink' : 'text-stone-200 hover:text-white' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex flex-wrap items-center gap-2 text-sm font-semibold">
            @guest
                <a href="{{ route('login') }}" class="rounded-full border border-stone-600 px-4 py-1.5">Вхід</a>
                <a href="{{ route('register') }}" class="rounded-full bg-paper px-4 py-1.5 text-ink">Реєстрація</a>
            @else
                @can('admin')
                    <a href="{{ route('admin.index') }}" class="rounded-full border border-stone-600 bg-stone-800 px-4 py-1.5">Адмін-панель</a>
                @endcan
                <a href="{{ route('profile') }}" class="rounded-full bg-paper px-4 py-1.5 text-ink">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-full border border-stone-600 px-4 py-1.5 font-normal">Вихід</button>
                </form>
            @endguest
        </div>
    </div>
</header>
