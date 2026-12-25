<header class="bg-gray-900 text-white">
    <nav aria-label="Main navigation" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">
            Student &amp; Course Management
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Home
            </a>

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <span class="px-2 py-1 text-xs text-gray-300 border-l border-gray-700">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>
                <form action="{{ route('logout') }}" method="POST" class="delete-form inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white transition cursor-pointer">
                        Log out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Log in
                </a>
                <a href="{{ route('register') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'bg-blue-600 text-white hover:bg-blue-700' }}">
                    Register
                </a>
            @endguest
        </div>
    </nav>
</header>
