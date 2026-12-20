@php
    $links = [
        ['Home', 'home', 'home'],
        ['Profile', 'profile', 'profile'],
        ['About', 'about', 'about'],
        ['Education', 'education', 'education'],
        ['Experience', 'experience', 'experience'],
        ['Blog', 'blog.index', 'blog.*'],
        ['Contact', 'contact', 'contact'],
    ];

    $isAdminArea = request()->routeIs('dashboard', 'posts.*', 'contacts.*');
@endphp

<nav class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-4">
        <a href="{{ route('home') }}" class="shrink-0 text-xl font-bold text-indigo-600">Portofolio Saya</a>

        <ul class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium">
            @foreach ($links as [$label, $name, $pattern])
                <li>
                    <a href="{{ route($name) }}"
                       class="{{ request()->routeIs($pattern) ? 'text-indigo-600' : 'text-slate-500 hover:text-indigo-600' }} transition-colors">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        @auth
            @if (Auth::user()->role === 'admin')
                <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            @click="open = ! open"
                            class="inline-flex items-center gap-1.5 rounded-md border px-3 py-1.5 text-sm font-medium transition {{ $isAdminArea ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="h-4 w-4 text-slate-400 transition-transform" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         x-transition
                         class="absolute right-0 z-50 mt-2 w-48 rounded-md border border-slate-200 bg-white py-1 shadow-lg">
                        <a href="{{ route('dashboard') }}"
                           class="block px-4 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-indigo-50 font-medium text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('posts.index') }}"
                           class="block px-4 py-2 text-sm {{ request()->routeIs('posts.*') ? 'bg-indigo-50 font-medium text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            Kelola Posts
                        </a>
                        <a href="{{ route('contacts.index') }}"
                           class="block px-4 py-2 text-sm {{ request()->routeIs('contacts.*') ? 'bg-indigo-50 font-medium text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            Messages
                        </a>

                        <div class="my-1 border-t border-slate-100"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-slate-600">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-500 hover:text-indigo-600">Logout</button>
                    </form>
                </div>
            @endif
        @else
            <a href="{{ route('login') }}"
               class="shrink-0 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('login') ? 'border-indigo-200 bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50 hover:text-indigo-600' }}">
                Login
            </a>
        @endauth
    </div>
</nav>
