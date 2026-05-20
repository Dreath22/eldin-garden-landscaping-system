<nav class="navbar">
    <a href="{{ url('/') }}" class="logo">
      <div class="logo-icon">
        <x-application-logo />
      </div>
      {{ config('app.name', 'GreenScape') }}
    </a>
    <div class="menu-toggle" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <ul class="nav-links" id="navLinks">
      <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
          Home
      </x-nav-link>
      <x-nav-link :href="route('about')" :active="Request::is('about')">
          About
      </x-nav-link>
      <x-nav-link :href="route('services')" :active="Request::is('services')">
          Services
      </x-nav-link>
      <x-nav-link :href="route('gallery')" :active="Request::is('gallery')">
          Gallery
      </x-nav-link>
      <x-nav-link :href="route('contact')" :active="Request::is('contact')">
          Contact
      </x-nav-link>
      
      @if (Route::has('login'))
        @auth
            <!-- Container for Authenticated User UI elements -->
            <div class="flex items-center space-x-4">
                <x-nav-link :href="route('dashboard')" :active="Request::is('dashboard')">
                    Dashboard
                </x-nav-link>

                <!-- User Profile Dropdown Menu -->
                <div class="hidden sm:flex sm:items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <!-- Displays the logged-in user's name -->
                                <div>{{ Auth::user()->name }}</div>

                                <!-- Down arrow SVG icon (Fixed Backslashes) -->
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <!-- Link to Profile Edit Page -->
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication / Logout Form -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        @else 
            <li>
                <a href="{{ route('login') }}" class="btn-login">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-login">Register</a>
                @endif
            </li>
        @endauth
    @endif
    </ul>
</nav>