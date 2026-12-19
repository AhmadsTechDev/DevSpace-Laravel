 <!-- Navbar -->
 <nav class="bg-slate-800" x-data="{ mobileMenuOpen: false, profileOpen: false }">

     <div class="mx-auto flex h-14 max-w-[1070px] items-center justify-between px-4">

         <!-- Logo -->
         <a href="/" class="flex items-center" aria-label="Home">
             <svg class="h-8 w-8 text-indigo-400" viewBox="0 0 40 40" fill="currentColor">
                 <path d="M5 13C13 2 24 2 35 10C26 7 19 9 13 17C10 20 7 20 3 18C7 18 10 16 13 13C10 13 7 13 5 13Z" />
                 <path
                     d="M5 26C13 15 24 15 35 23C26 20 19 22 13 30C10 33 7 33 3 31C7 31 10 29 13 26C10 26 7 26 5 26Z" />
             </svg>
         </a>

         <!-- Desktop Navigation -->
         <div class="hidden h-full items-center gap-1 md:flex">
             <x-my-nav-link href="/" :current="request()->is('/')">Home</x-my-nav-link>
             <x-my-nav-link href="/posts" :current="request()->is('posts*')">Blog</x-my-nav-link>
             <x-my-nav-link href="/about" :current="request()->is('about')">About</x-my-nav-link>
             <x-my-nav-link href="/contact" :current="request()->is('contact')">Contact</x-my-nav-link>
         </div>

         <!-- Desktop Profile -->
         <div class="relative hidden md:block" @click.outside="profileOpen = false">

             @if (Auth::check())
                 <button @click="profileOpen = !profileOpen" :aria-expanded="profileOpen" type="button"
                     class="inline-flex items-center gap-2 rounded-md px-2 py-1 text-sm font-medium text-white transition duration-150 ease-in-out hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                     <span class="flex h-9 w-9 overflow-hidden rounded-full border-2 border-slate-600 bg-slate-500">
                         <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/default-avatar.png.jpg') }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                     </span>
                     <span>{{ Auth::user()->name }}</span>
                     <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                         aria-hidden="true">
                         <path fill-rule="evenodd"
                             d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                             clip-rule="evenodd" />
                     </svg>
                 </button>
             @else
                 <a href="{{ route('login') }}"
                     class="text-white text-sm font-medium hover:bg-slate-600 transition-colors duration-200 px-2 py-1 rounded-md">Login</a>
                 <span class="text-white text-sm font-medium mx-2">|</span>
                 <a href="{{ route('register') }}"
                     class="text-white text-sm font-medium hover:bg-slate-600 transition-colors duration-200 px-2 py-1 rounded-md">Register</a>
             @endif

             <div x-cloak x-show="profileOpen" x-transition
                 class="absolute right-0 top-full z-50 mt-2 w-48 overflow-hidden rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5">
                 <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                     Your Profile
                 </a>

                 <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">
                     Dashboard
                 </a>
                 <form method="POST" action="{{ route('logout') }}">
                     @csrf
                     <button type="submit" class="block w-full cursor-pointer px-3 py-2 text-left text-sm text-gray-600 hover:bg-gray-50">
                         Log out
                     </button>
                 </form>

             </div>

         </div>

         <!-- Mobile Hamburger -->
         <button @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen"
             aria-label="Toggle navigation"
             class="rounded-md p-2 text-slate-300 hover:bg-slate-700 hover:text-white md:hidden">
             <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
             </svg>

             <svg x-cloak x-show="mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
             </svg>
         </button>

     </div>

     <!-- Mobile Menu -->
     <div x-cloak x-show="mobileMenuOpen" x-transition class="border-t border-slate-700 px-4 pb-4 pt-3 md:hidden">

         <!-- Main Navigation -->
         <div class="flex flex-col gap-1">

             <x-my-nav-link href="/" :current="request()->is('/')">Home</x-my-nav-link>
             <x-my-nav-link href="/posts" :current="request()->is('posts*')">Blog</x-my-nav-link>
             <x-my-nav-link href="/about" :current="request()->is('about')">About</x-my-nav-link>
             <x-my-nav-link href="/contact" :current="request()->is('contact')">Contact</x-my-nav-link>

         </div>

         <!-- Divider -->
         <div class="my-3 border-t border-slate-700"></div>

         <!-- Mobile Profile -->
         @auth
             <div class="flex items-center gap-3 px-3 py-2">
                 <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/default-avatar.png.jpg') }}" alt="{{ auth()->user()->name }}" class="h-9 w-9 rounded-full object-cover">
                 <div class="min-w-0">
                     <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                     <p class="truncate text-xs text-slate-400">{{ Auth::user()->email }}</p>
                 </div>
             </div>

             <div class="mt-2 flex flex-col gap-1">
                 <a href="{{ route('profile.edit') }}" @click="mobileMenuOpen = false"
                     class="rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-700 hover:text-white">
                     Your Profile
                 </a>
                 <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false"
                     class="rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-700 hover:text-white">
                     Dashboard
                 </a>
                 <form method="POST" action="{{ route('logout') }}">
                     @csrf
                     <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm text-slate-300 hover:bg-slate-700 hover:text-white">
                         Log out
                     </button>
                 </form>
             </div>
         @else
             <div class="mt-3 flex gap-2">
                 <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-700 hover:text-white">Login</a>
                 <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-700 hover:text-white">Register</a>
             </div>
         @endauth

     </div>

 </nav>
