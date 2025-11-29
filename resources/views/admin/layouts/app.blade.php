<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animated-gradient-bg {
            background: linear-gradient(-45deg, #f3f4f6, #e0e7ff, #fce7f3, #dcfce7);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
        }
    </style>
</head>
<body class="animated-gradient-bg">
    <!-- Top Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-700 shadow-2xl">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center transform hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2 bg-blue-500/20 px-4 py-2 rounded-lg backdrop-blur-sm">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    </div>
                    <span class="text-white font-semibold">{{ auth()->user()->nama }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button class="text-white hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-200 backdrop-blur-sm bg-blue-500/20">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white/95 shadow-2xl min-h-screen border-r border-gray-200 backdrop-blur-sm">
            <div class="p-6">
                <div class="mb-8 pb-4 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Menu</h2>
                </div>
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-4m0 0l4 4m-4-4V8"></path></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.jabatan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ request()->routeIs('admin.jabatan.*') ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Jabatan
                    </a>
                    <a href="{{ route('admin.karyawan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition duration-200 {{ request()->routeIs('admin.karyawan.*') ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Karyawan
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-auto">
            @if($message = Session::get('success'))
                <div class="mb-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 rounded-lg shadow-md backdrop-blur-sm">
                    {{ $message }}
                </div>
            @endif

            @if($message = Session::get('error'))
                <div class="mb-4 p-4 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-md backdrop-blur-sm">
                    {{ $message }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
