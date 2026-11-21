<div x-data="{ mobileOpen: false }">
    <!-- Mobile Top Header Bar (Shown only on small/medium screens) -->
    <header class="sticky top-0 z-40 flex h-14 items-center border-b border-gray-200 bg-white/95 px-4 backdrop-blur-md lg:hidden">
        <button
            @click="mobileOpen = true"
            type="button"
            class="inline-flex items-center justify-center rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500"
            aria-label="Open sidebar menu"
        >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </header>

    <!-- Mobile Slide-out Drawer (Backdrop + Sidebar) -->
    <div
        x-show="mobileOpen"
        class="fixed inset-0 z-50 lg:hidden"
        style="display: none;"
    >
        <!-- Backdrop -->
        <div
            x-show="mobileOpen"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileOpen = false"
            class="fixed inset-0 bg-gray-900/40 backdrop-blur-xs"
        ></div>

        <!-- Offcanvas Sheet -->
        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-250 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative flex w-72 max-w-[80vw] flex-col bg-white h-full shadow-2xl p-4"
        >
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <x-application-logo class="h-7 w-7 text-emerald-600" />
                    <span class="text-base font-bold text-gray-900">Tulime</span>
                </a>
                <button @click="mobileOpen = false" class="rounded-lg p-1.5 text-gray-400 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Nav Links -->
            <nav class="mt-4 space-y-1.5 flex-1">
                <a
                    href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'text-gray-700 hover:bg-gray-100 font-semibold' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a
                    href="{{ route('animals.index') }}"
                    class="{{ request()->routeIs('animals.*') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'text-gray-700 hover:bg-gray-100 font-semibold' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>My Animals</span>
                </a>

                <a
                    href="{{ route('activities.index') }}"
                    class="{{ request()->routeIs('activities.*') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'text-gray-700 hover:bg-gray-100 font-semibold' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span>Farm Activities</span>
                </a>

                <a
                    href="{{ route('listings.index') }}"
                    class="{{ request()->routeIs('listings.*') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'text-gray-700 hover:bg-gray-100 font-semibold' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Marketplace</span>
                </a>
            </nav>

            <!-- Bottom Account Control on mobile drawer (avatar initial button toggles popover) -->
            <div class="border-t border-gray-100 pt-3 relative" x-data="{ mobileAccountOpen: false }">
                <div class="flex items-center px-2">
                    <button
                        @click="mobileAccountOpen = !mobileAccountOpen"
                        type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-700 text-sm font-bold text-white shadow-xs transition hover:bg-emerald-800 hover:ring-2 hover:ring-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                        aria-label="Account menu"
                    >
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </button>
                </div>

                <!-- Mobile Account Popover (opens upward from the bottom) -->
                <div
                    x-show="mobileAccountOpen"
                    @click.outside="mobileAccountOpen = false"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                    class="absolute bottom-full left-0 mb-3 w-60 rounded-2xl border border-gray-200/90 bg-white p-2 shadow-2xl ring-1 ring-gray-900/5 z-50"
                    style="display: none;"
                >
                    <div class="border-b border-gray-100 bg-stone-50/70 p-3 rounded-xl mb-1">
                        <p class="text-xs font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-gray-600 truncate">{{ Auth::user()->farm_name ?: 'Farm profile pending' }}</p>
                        @if (Auth::user()->district)
                            <div class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">
                                <svg class="h-3 w-3 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ Auth::user()->district }}{{ Auth::user()->village ? ', '.Auth::user()->village : '' }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-700 rounded-lg hover:bg-stone-50 transition">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>{{ __('Farm Profile & Settings') }}</span>
                        </a>

                        <a href="{{ route('animals.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-700 rounded-lg hover:bg-stone-50 transition">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>{{ __('Herd Registry') }}</span>
                        </a>

                        <a href="{{ route('listings.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-700 rounded-lg hover:bg-stone-50 transition">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span>{{ __('Marketplace Listings') }}</span>
                        </a>
                    </div>

                    <div class="border-t border-gray-100 pt-1 mt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-red-600 rounded-lg hover:bg-red-50 transition">
                                <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>{{ __('Log Out') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Vertical Side Navigation Bar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-52 lg:shrink-0 lg:h-screen lg:sticky lg:top-0 border-r border-emerald-100/80 bg-white p-3 justify-between select-none">
        <div>
            <!-- Brand Anchor -->
            <a href="{{ route('dashboard') }}" class="group flex items-center gap-2.5 px-2 py-2 rounded-xl transition hover:bg-stone-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
                <x-application-logo class="h-8 w-8 text-emerald-600 transition-transform group-hover:scale-105 shrink-0" />
                <span class="leading-tight">
                    <span class="block text-base font-bold tracking-tight text-gray-900">Tulime</span>
                    <span class="block text-[9px] font-semibold uppercase tracking-widest text-emerald-700">Livestock System</span>
                </span>
            </a>

            <!-- Section Label -->
            <div class="mt-8 px-3">
                <p class="text-[10px] font-extrabold uppercase tracking-widest text-gray-400">Farm Operations</p>
            </div>

            <!-- Vertical Navigation Links -->
            <nav class="mt-2 space-y-1.5">
                <a
                    href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/80 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-stone-50 font-semibold' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 shrink-0 text-emerald-600" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>{{ __('Dashboard') }}</span>
                </a>

                <a
                    href="{{ route('animals.index') }}"
                    class="{{ request()->routeIs('animals.*') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/80 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-stone-50 font-semibold' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 shrink-0 text-emerald-600" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>{{ __('My Animals') }}</span>
                </a>

                <a
                    href="{{ route('activities.index') }}"
                    class="{{ request()->routeIs('activities.*') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/80 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-stone-50 font-semibold' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 shrink-0 text-emerald-600" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span>{{ __('Farm Activities') }}</span>
                </a>

                <a
                    href="{{ route('listings.index') }}"
                    class="{{ request()->routeIs('listings.*') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/80 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-stone-50 font-semibold' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition"
                >
                    <svg class="h-4 w-4 shrink-0 text-emerald-600" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>{{ __('Marketplace') }}</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Account Control (Shows only Avatar initial of first letter; details show on click) -->
        <div class="border-t border-gray-100 pt-3 relative" x-data="{ accountOpen: false }">
            <div class="flex items-center px-2">
                <!-- Account trigger: just the avatar circle showing initial of first letter -->
                <button
                    @click="accountOpen = !accountOpen"
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-700 text-sm font-bold text-white shadow-xs transition hover:bg-emerald-800 hover:ring-2 hover:ring-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    aria-label="Account menu"
                >
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>
            </div>

            <!-- Account Dropdown Popover (opens upward from the bottom) -->
            <div
                x-show="accountOpen"
                @click.outside="accountOpen = false"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                class="absolute bottom-full left-0 mb-3 w-60 rounded-2xl border border-gray-200/90 bg-white p-2 shadow-2xl ring-1 ring-gray-900/5 z-50"
                style="display: none;"
            >
                <!-- User & Farm Info Header -->
                <div class="border-b border-gray-100 bg-stone-50/70 p-3 rounded-xl mb-1">
                    <p class="text-xs font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[11px] text-gray-600 truncate">{{ Auth::user()->farm_name ?: 'Farm profile pending' }}</p>
                    @if (Auth::user()->district)
                        <div class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">
                            <svg class="h-3 w-3 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ Auth::user()->district }}{{ Auth::user()->village ? ', '.Auth::user()->village : '' }}</span>
                        </div>
                    @endif
                </div>

                <div class="py-1">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-700 rounded-lg hover:bg-stone-50 transition">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>{{ __('Farm Profile & Settings') }}</span>
                    </a>

                    <a href="{{ route('animals.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-700 rounded-lg hover:bg-stone-50 transition">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>{{ __('Herd Registry') }}</span>
                    </a>

                    <a href="{{ route('listings.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-700 rounded-lg hover:bg-stone-50 transition">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span>{{ __('Marketplace Listings') }}</span>
                    </a>
                </div>

                <div class="border-t border-gray-100 pt-1 mt-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-red-600 rounded-lg hover:bg-red-50 transition">
                            <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>{{ __('Log Out') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>
</div>
