<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | TaskUs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        // Initial theme check
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="bg-[#f8fafc] dark:bg-gray-950 flex h-screen overflow-hidden transition-colors duration-300">

    <aside class="w-64 bg-white dark:bg-gray-900 border-r dark:border-gray-800 flex flex-col transition-colors">
        <div class="p-8"><h1 class="text-2xl font-black text-blue-600 tracking-tighter">TaskUs</h1></div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('tasks.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-200 dark:shadow-none"> Dashboard </a> 
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 p-3 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 font-bold transition-all"> My Board </a> 
        </nav> 
        <div class="p-6 border-t dark:border-gray-800">
            <button onclick="toggleTheme()"
            class="w-full p-3 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-200 dark:hover:bg-gray-700 transition-all"> 
                <span class="dark:hidden">Dark Mode</span> 
                <span class="hidden dark:inline">Light Mode</span> 
            </button> 
        </div>
    </aside>

    <main class="flex-1 p-10 overflow-y-auto">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-black dark:text-white">Analytics Overview 👋</h2>
                <p class="text-gray-500 dark:text-gray-400 font-medium">Detailed breakdown of your task distribution.</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Total Tasks</p>
                <p class="text-2xl font-black dark:text-white">{{ $total }}</p>
            </div>
        </header>

        <div class="bg-white dark:bg-gray-900 p-12 rounded-[3.5rem] shadow-sm border dark:border-gray-800 transition-colors mb-10">
            <h3 class="text-xl font-black dark:text-white mb-10 flex items-center gap-2">
                Task Status
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div class="flex flex-col items-center">
                    <div class="relative w-48 h-48 flex items-center justify-center mb-6">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" class="text-gray-100 dark:text-gray-800" />
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="{{ 502.6 - (502.6 * $completedPercent / 100) }}" class="text-green-500 transition-all duration-1000" stroke-linecap="round" />
                        </svg>
                        <span class="text-4xl font-black dark:text-white">{{ $completedPercent }}%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        <span class="font-black text-gray-600 dark:text-gray-300 uppercase text-xs tracking-widest">Completed</span>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <div class="relative w-48 h-48 flex items-center justify-center mb-6">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" class="text-gray-100 dark:text-gray-800" />
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="{{ 502.6 - (502.6 * $progressPercent / 100) }}" class="text-blue-500 transition-all duration-1000" stroke-linecap="round" />
                        </svg>
                        <span class="text-4xl font-black dark:text-white">{{ $progressPercent }}%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                        <span class="font-black text-gray-600 dark:text-gray-300 uppercase text-xs tracking-widest">In Progress</span>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <div class="relative w-48 h-48 flex items-center justify-center mb-6">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" class="text-gray-100 dark:text-gray-800" />
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="{{ 502.6 - (502.6 * $newPercent / 100) }}" class="text-red-500 transition-all duration-1000" stroke-linecap="round" />
                        </svg>
                        <span class="text-4xl font-black dark:text-white">{{ $newPercent }}%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <span class="font-black text-gray-600 dark:text-gray-300 uppercase text-xs tracking-widest">Not Started</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10">
            <h3 class="text-xl font-black dark:text-white mb-6">Recent Tasks</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($tasks->take(4) as $task)
                <div class="bg-white dark:bg-gray-900 p-6 rounded-[2rem] border dark:border-gray-800 shadow-sm flex flex-col transition-all">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-black uppercase tracking-widest text-blue-500">{{ $task->status }}</span>
                        <span class="text-[10px] text-gray-400 font-bold italic">{{ $task->due_date }}</span>
                    </div>
                    <h4 class="font-black text-lg dark:text-white mb-1">{{ $task->title }}</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed">
                        {{ $task->description ?? 'No description provided.' }}
                    </p>
                </div>
                @empty
                <div class="col-span-2 text-center py-10 bg-gray-50 dark:bg-gray-900/50 rounded-3xl border-2 border-dashed dark:border-gray-800 italic text-gray-400">
                    No tasks found.
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</body>
</html>