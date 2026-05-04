<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | TaskUs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden">

    <aside class="w-64 bg-white border-r flex flex-col">
        <div class="p-8">
            <h1 class="text-2xl font-black text-blue-600 tracking-tighter">TaskUs</h1>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('tasks.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-200"> Dashboard </a> 
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 p-3 rounded-xl text-gray-500 hover:bg-gray-100 font-bold transition-all"> My Board </a> 
        </nav> 
    </aside>

    <main class="flex-1 p-10 overflow-y-auto">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-black text-gray-900">Analytics Overview 👋</h2>
                <p class="text-gray-500 font-medium">Detailed breakdown of your task distribution.</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Total Tasks</p>
                <p class="text-2xl font-black text-gray-900">{{ $total }}</p>
            </div>
        </header>

        <div class="bg-white p-12 rounded-[3.5rem] shadow-sm border border-gray-100 mb-10">
            <h3 class="text-xl font-black text-gray-900 mb-10 flex items-center gap-2">
                Task Status
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div class="flex flex-col items-center">
                    <div class="relative w-48 h-48 flex items-center justify-center mb-6">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" class="text-gray-100" />
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="{{ 502.6 - (502.6 * $completedPercent / 100) }}" class="text-green-500 transition-all duration-1000" stroke-linecap="round" />
                        </svg>
                        <span class="text-4xl font-black text-gray-900">{{ $completedPercent }}%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        <span class="font-black text-gray-600 uppercase text-xs tracking-widest">Completed</span>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <div class="relative w-48 h-48 flex items-center justify-center mb-6">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" class="text-gray-100" />
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="{{ 502.6 - (502.6 * $progressPercent / 100) }}" class="text-blue-500 transition-all duration-1000" stroke-linecap="round" />
                        </svg>
                        <span class="text-4xl font-black text-gray-900">{{ $progressPercent }}%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                        <span class="font-black text-gray-600 uppercase text-xs tracking-widest">In Progress</span>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <div class="relative w-48 h-48 flex items-center justify-center mb-6">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" class="text-gray-100" />
                            <circle cx="96" cy="96" r="80" stroke="currentColor" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="{{ 502.6 - (502.6 * $newPercent / 100) }}" class="text-red-500 transition-all duration-1000" stroke-linecap="round" />
                        </svg>
                        <span class="text-4xl font-black text-gray-900">{{ $newPercent }}%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <span class="font-black text-gray-600 uppercase text-xs tracking-widest">Not Started</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10">
            <h3 class="text-xl font-black text-gray-900 mb-6">Recent Tasks</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($tasks->take(4) as $task)
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex flex-col transition-all">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-black uppercase tracking-widest text-blue-500">{{ $task->status }}</span>
                        <span class="text-[10px] text-gray-400 font-bold italic">{{ $task->due_date }}</span>
                    </div>
                    <h4 class="font-black text-lg text-gray-900 mb-1">{{ $task->title }}</h4>
                    <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed">
                        {{ $task->description ?? 'No description provided.' }}
                    </p>
                </div>
                @empty
                <div class="col-span-2 text-center py-10 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 italic text-gray-400">
                    No tasks found.
                </div>
                @endforelse
            </div>
        </div>
    </main>

</body>
</html>