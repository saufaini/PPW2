@php
    $links = [
        ['Home', 'home', 'home'],
        ['Profile', 'profile', 'profile'],
        ['About', 'about', 'about'],
        ['Education', 'education', 'education'],
        ['Experience', 'experience', 'experience'],
        ['Posts', 'posts.index', 'posts.*'],
        ['Blog', 'blog.index', 'blog.*'],
        ['Contact', 'contact', 'contact'],
    ];

    if (Auth::check() && Auth::user()->role === 'admin') {
        $links[] = ['Dashboard', 'dashboard', 'dashboard'];
    }
@endphp

<nav class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-4">
        <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">Portofolio Saya</a>

        <ul class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
            @foreach ($links as [$label, $name, $pattern])
                <li>
                    <a href="{{ route($name) }}"
                       class="{{ request()->routeIs($pattern) ? 'font-semibold text-indigo-600' : 'text-slate-500 hover:text-indigo-600' }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        @auth
            <div class="flex items-center gap-3 text-sm">
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('contacts.index') }}" class="text-slate-600 hover:text-indigo-600">Messages</a>
                @endif

                <span class="text-slate-600">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-indigo-600">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</nav>
    </div>
</nav>


