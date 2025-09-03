<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBlog | Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-dropdown-menu {
            transition: all 0.3s ease;
        }
        .icon {
            display: inline-block;
            width: 1em;
            height: 1em;
            background-size: cover;
        }
        .sidebar-menu-active {
            background-color: #374151;
            color: #ffffff !important;
        }
        .sidebar-menu-active svg {
            color: #60a5fa;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <aside class="bg-gray-800 text-white flex-shrink-0 w-64 relative z-10 flex flex-col" id="sidebar">
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-700">
                <div class="flex items-center space-x-2">
                    <svg class="w-6 h-6 text-blue-400" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-4.86 8.86l-3 3.87L9 13.14 6 17h12l-3.86-5.14z"/>
                    </svg>
                    <h1 class="text-xl font-bold">I<span class="text-blue-400">Blog</span></h1>
                </div>
                <button id="sidebar-toggle" class="text-gray-400 hover:text-white md:hidden">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            
            <div class="flex-grow px-2 py-4 overflow-y-auto">
                <nav class="flex-1 space-y-1">
                    <div>
                        <a href="{{ route('dashboard.index') }}" class="flex items-center px-3 py-3 text-sm font-medium rounded-md {{ Request::routeIs('dashboard.index') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 text-blue-400 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </div>
                    
                    <div class="sidebar-dropdown">
                        <button class="sidebar-dropdown-toggle flex items-center w-full px-3 py-3 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white {{ Request::routeIs('dashboard.category.index') || Request::routeIs('dashboard.category.create') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 9h-2V7h-2v5H7l4 4 4-4z"/>
                            </svg>
                            <span>Category Management</span>
                            <svg class="w-3 h-3 ml-auto" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </button>
                        <div class="sidebar-dropdown-menu hidden pl-2 mt-1 space-y-1">
                            <a href="{{ route('dashboard.category.create') }}" class="flex items-center px-3 py-2 text-sm rounded-md text-gray-300 hover:bg-gray-700 hover:text-white pl-11 {{ Request::routeIs('dashboard.category.create') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <svg class="w-3 h-3 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34a.9959.9959 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                                <span>Create Category</span>
                            </a>
                            <a href="{{ route('dashboard.category.index') }}" class="flex items-center px-3 py-2 text-sm rounded-md text-gray-300 hover:bg-gray-700 hover:text-white pl-11 {{ Request::routeIs('dashboard.category.index') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <svg class="w-3 h-3 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34a.9959.9959 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                                <span>Category List</span>
                            </a>
                        </div>
                    </div>
                    <div class="sidebar-dropdown">
                        <button class="sidebar-dropdown-toggle flex items-center w-full px-3 py-3 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white {{ Request::routeIs('dashboard.post.index') || Request::routeIs('dashboard.post.create') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 9h-2V7h-2v5H7l4 4 4-4z"/>
                            </svg>
                            <span>Post Management</span>
                            <svg class="w-3 h-3 ml-auto" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </button>
                        <div class="sidebar-dropdown-menu hidden pl-2 mt-1 space-y-1">
                            <a href="{{ route('dashboard.post.create') }}" class="flex items-center px-3 py-2 text-sm rounded-md text-gray-300 hover:bg-gray-700 hover:text-white pl-11 {{ Request::routeIs('dashboard.post.create') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <svg class="w-3 h-3 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34a.9959.9959 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                                <span>Create Post</span>
                            </a>
                            <a href="{{ route('dashboard.post.index') }}" class="flex items-center px-3 py-2 text-sm rounded-md text-gray-300 hover:bg-gray-700 hover:text-white pl-11 {{ Request::routeIs('dashboard.post.index') ? 'sidebar-menu-active' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <svg class="w-3 h-3 mr-3" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34a.9959.9959 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                                <span>Post List</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <a href="#" class="flex items-center px-3 py-3 text-sm font-medium rounded-md">
                            <svg class="w-5 h-5 text-blue-400 mr-2" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 15.5A3.5 3.5 0 0 1 8.5 12 3.5 3.5 0 0 1 12 8.5a3.5 3.5 0 0 1 3.5 3.5 3.5 3.5 0 0 1-3.5 3.5zm7.43-2.53c.05-.32.07-.65.07-.97s-.02-.65-.07-.97l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65A.488.488 0 0 0 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17.59-1.69.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.05.32-.07.65-.07.97s.02.65.07.97l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.59 1.69-.98l2.49 1c.23.09.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65z"/>
                            </svg>
                            <span>Setting</span>
                        </a>
                    </div>
                </nav>
            </div>
            
            <div class="mt-auto px-4 py-4 border-t border-gray-700">
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="w-10 h-10 rounded-full">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">John Doe</p>
                        <a href="#" class="text-xs font-medium text-gray-400 hover:text-gray-200">View profile</a>
                    </div>
                </div>
                <button class="mt-4 w-full flex items-center justify-center px-4 py-2 rounded-md text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    <svg class="w-4 h-4 mr-2" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.59L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                    </svg>
                    Sign out
                </button>
            </div>
        </aside>
        <div class="flex-1 overflow-auto">
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="flex justify-between items-center px-4 py-4 sm:px-6 lg:px-8">
                    <button class="md:hidden text-gray-500 focus:outline-none" id="mobile-menu-button">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/>
                        </svg>
                    </button>
                    
                    <div class="flex-1 max-w-md mx-4">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M15.5 14h-.79-.08l-2.71-2.72C12.53 10.34 13 9.2 13 8c0-2.76-2.24-5-5-5S3 5.24 3 8s2.24 5 5 5c1.2 0 2.34-.47 3.28-1.27l2.72 2.72.08.08v.79l4 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 8s2.01-6 6-6 6 2.01 6 6-2.01 6-6 6z"/>
                                </svg>
                            </div>
                            <input type="text" placeholder="Search dashboard..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <button class="p-1 text-gray-400 hover:text-gray-500 focus:outline-none">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                            </svg>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-gray-500 focus:outline-none">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V8l8 5 8-5v10zm-8-7L4 6h16l-8 5z"/>
                            </svg>
                        </button>
                        
                        <div class="relative">
                            <button id="user-menu-button" class="flex items-center space-x-2 focus:outline-none">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="w-8 h-8 rounded-full">
                                <span class="hidden md:inline text-gray-700">John Doe</span>
                                <svg class="w-3 h-3 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M7 10l5 5 5-5z"/>
                                </svg>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Notifications</a>
                                <div class="border-t border-gray-200"></div>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            @yield('dashboard_content')
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const dropdownToggles = document.querySelectorAll('.sidebar-dropdown-toggle');
        const userMenuButton = document.getElementById('user-menu-button');
        const userMenu = document.getElementById('user-menu');
        const userMenuWrapper = userMenuButton.parentElement;

        document.querySelectorAll('.sidebar-dropdown-menu').forEach(menu => {
            if (menu.querySelector('.sidebar-menu-active')) {
                menu.classList.remove('hidden');
                menu.previousElementSibling.classList.add('bg-gray-700', 'text-white');
            }
        });

        mobileMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('hidden');
        });

        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdownMenu = this.nextElementSibling;
                document.querySelectorAll('.sidebar-dropdown-menu').forEach(menu => {
                    if (menu !== dropdownMenu) menu.classList.add('hidden');
                });
                dropdownMenu.classList.toggle('hidden');
            });
        });

        userMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            userMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!userMenuWrapper.contains(e.target)) {
                userMenu.classList.add('hidden');
            }
        });
    });
</script>
</body>
</html>
