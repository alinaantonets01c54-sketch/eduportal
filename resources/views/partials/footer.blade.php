<footer class="mt-10 bg-[#111] text-stone-300">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 px-4 py-10 sm:px-8">
        <div>
            <p class="flex items-center gap-3 text-white"><span class="h-3 w-3 rounded-full bg-white"></span><span class="font-serif text-xl font-bold">EduPortal</span></p>
            <p class="mt-3 text-sm text-stone-400">Авторка та кураторка проєкту: Антонець Аліна • Семестр 2026/2027</p>
        </div>
        <nav class="flex flex-wrap gap-6 text-sm font-semibold">
            <a href="{{ route('about') }}">Про мене</a>
            <a href="{{ route('courses.index') }}">Реєстр дисциплін</a>
            <a href="{{ route('resources') }}">Корисні ресурси</a>
            <a href="{{ route('contacts') }}">Контакти</a>
        </nav>
    </div>
</footer>
