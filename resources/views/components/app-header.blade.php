<header class="transition-all duration-300 ease-in-out max-w-7xl mx-auto">

    <div class="flex justify-between items-center px-4 sm:px-6 lg:px-4 py-4">
        <div class="flex items-center gap-12">
            <a href="/" class="flex items-center justify-start gap-2 transition-all duration-300 ease-in-out">
                <x-app-logo-icon />
            </a>

            <nav
                class="hidden md:flex text-lg text-stone-200 font-medium gap-8 items-center justify-center transition-all duration-300 ease-in-out">

                <a href="{{ route('dashboard') }}"
                    class="nav-link hover:text-yellow-400 transition-all duration-300 ease-in-out">
                    Dashboard
                </a>

                <a href="{{ route('elections.index') }}"
                    class="nav-link hover:text-yellow-400 transition-all duration-300 ease-in-out">
                    Elections
                </a>

                <a href="{{ route('voter.list') }}"
                    class="nav-link hover:text-yellow-400 transition-all duration-300 ease-in-out">
                    Voter List
                </a>

                @auth
                    <a href="{{ route('vote.index') }}" class="nav-link hover:text-yellow-400 transition-all duration-300 ease-in-out">
                        Vote
                    </a>
                @endauth

                <a href="{{ route('result.index') }}" class="nav-link hover:text-yellow-400 transition-all duration-300 ease-in-out">
                    Results
                </a>

            </nav>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <div class="flex items-center gap-4 justify-end relative" x-data="{ open: false }"
                    @click.outside="open = false">
                    <button class="nav-link relative" @click="open = !open">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=4A5568&background=FFFFFF"
                            alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full">
                    </button>
                    <div x-cloak
                        class="absolute top-full right-0 mt-2 p-2 w-48 flex flex-col gap-2 bg-white rounded-md shadow-lg"
                        x-show="open">
                        <div class="p-3 flex flex-col text-left bg-blue-100 rounded-md">
                            <span class="text-xs font-medium">Signed in as:</span>
                            <span class="text-sm font-semibold capitalize">{{ auth()->user()->name }}</span>
                        </div>
                        @if (auth()->user()->canAccessAdminPanel())
                            <a href="/admin"
                                class="w-full text-center py-2 px-4 bg-blue-400 hover:bg-blue-500 text-white rounded-md">
                                Admin Panel
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button
                                class="w-full py-2 px-4 bg-red-500 hover:bg-red-600 text-white text-center rounded-md">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="nav-link rounded-md px-4 py-2 text-gray-200 hover:bg-gray-200 hover:text-black transition-all duration-300 ease-in-out">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="nav-link rounded-md bg-gray-200 hover:bg-yellow-400 px-4 py-2 text-gray-800 hover:text-black transition-all duration-300 ease-in-out">
                    Register
                </a>

            @endauth


        </div>
    </div>

</header>
