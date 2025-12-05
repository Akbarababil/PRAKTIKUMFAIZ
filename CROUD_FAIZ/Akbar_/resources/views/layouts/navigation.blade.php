<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo / Brand -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo_faiz.png') }}" alt="Logo Faiz" class="h-9 w-9 rounded-full">
                    <span class="text-xl font-semibold text-gray-900 tracking-wide">
                        Faiz Web
                    </span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex items-center space-x-8">
                @auth
                    @php
                        $links = [
                            ['name' => 'Home', 'route' => 'home'],
                            ['name' => 'About', 'route' => 'about'],
                            ['name' => 'Post', 'route' => 'post.index'],
                            ['name' => 'Mahasiswa', 'route' => 'mahasiswa.index'],
                            ['name' => 'Contact', 'route' => 'contact'],
                        ];
                    @endphp

                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}"
                           class="text-gray-700 hover:text-black font-medium transition">
                            {{ $link['name'] }}
                        </a>
                    @endforeach

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="border border-gray-300 px-4 py-1.5 rounded-md text-sm text-gray-700 hover:bg-gray-900 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="text-gray-700 hover:text-black font-medium transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-black transition">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Hamburger button -->
            <div class="sm:hidden">
                <button @click="open = !open" class="text-gray-700 hover:text-black">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden bg-white border-t border-gray-200">
        <div class="px-6 py-4 space-y-3">
            @auth
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="block text-gray-700 hover:text-black font-medium">
                        {{ $link['name'] }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full border border-gray-300 mt-3 px-4 py-2 rounded-md text-gray-700 hover:bg-gray-900 hover:text-white transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="block text-gray-700 hover:text-black font-medium">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="block bg-gray-900 text-white text-center py-2 rounded-md">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>
