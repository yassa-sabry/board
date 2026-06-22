@props(['title' => ''])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="h-full bg-gray-900 text-white">
    
    <div class="min-h-full">
        <nav class="bg-gray-800/50 border-b border-white/5">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="size-8" />
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <x-nav-bar href="/" :active="request()->is('/')">dashboard</x-nav-bar>
                                <x-nav-bar href="/aboute" :active="request()->is('aboute')">about</x-nav-bar>
                                <x-nav-bar href="/contact" :active="request()->is('contact')">contact</x-nav-bar>
                                <x-nav-bar href="/blog" :active="request()->is('blog')">blog</x-nav-bar>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6">
                           
                           <div class="flex items-center gap-4">
                                 @auth
                                         {{ auth()->user()->name }}
                                         <form action="/logout" method="POST" class="block w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-colors cursor-pointer">
                                                logout out
                                            </button>
                                        </form>

                                 @else
                                         <a href="/login" class="text-sm font-semibold text-gray-300 hover:text-white transition-colors duration-200">
                                              Sign in
                                          </a>

                                         <a href="/signup" class="rounded-md bg-indigo-500 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 transition-all duration-200 cursor-pointer">
                                             Sign up
                                         </a>
                                @endauth
                               
                            </div>

                            <el-dropdown class="relative ml-3">
                                
                                <el-menu anchor="bottom end" popover class="w-48 origin-top-right rounded-md bg-gray-800 py-1 outline-1 -outline-offset-1 outline-white/10">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5">Your profile</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5">Settings</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5">Sign out</a>
                                </el-menu>
                            </el-dropdown>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        @if($title)
            <header class="relative bg-gray-800 border-b border-white/10">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <h1 class="text-3xl font-bold tracking-tight text-white">{{ $title }}</h1>
                </div>
            </header>
        @endif

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                
                {{ $slot }}
                
            </div>
        </main>
    </div> </body>
</html>