<!DOCTYPE html>
<html lang="en" x-data="{ 
    openAddModal: false, 
    darkMode: localStorage.getItem('theme') === 'dark' 
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Work Board | TaskUs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f8fafc] dark:bg-gray-950 flex h-screen overflow-hidden transition-colors duration-300">

    <aside class="w-64 bg-white dark:bg-gray-900 border-r dark:border-gray-800 flex flex-col transition-colors">
        <div class="p-8"><h1 class="text-2xl font-black text-blue-600 tracking-tighter">TaskUs</h1></div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('tasks.dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl text-gray-500 dark:text-gray-400 font-bold hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">Dashboard</a>
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-200 dark:shadow-none">My Board</a>
        </nav>
        
        <div class="p-6 border-t dark:border-gray-800">
            <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light'); document.documentElement.classList.toggle('dark')" 
                    class="w-full p-3 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-200 dark:hover:bg-gray-700 transition-all">
                <span x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
            </button>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white dark:bg-gray-900 border-b dark:border-gray-800 px-8 py-4 flex justify-between items-center shadow-sm">
            <h2 class="text-xl font-bold dark:text-white">My Work Board</h2>
            <button @click="openAddModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl font-bold transition-all active:scale-95 shadow-md">
                + Add Task
            </button>
        </header>

        <main class="flex-1 overflow-x-auto p-8 bg-[#f8fafc] dark:bg-gray-950 transition-colors">
            <div class="flex gap-8 h-full items-start">
                @foreach(['new' => 'NEW TASK', 'progress' => 'IN PROGRESS', 'completed' => 'COMPLETED'] as $status => $label)
                <div class="flex-1 min-w-[350px] flex flex-col max-h-full bg-[#ebf0f4] dark:bg-gray-900/40 p-6 rounded-3xl transition-colors">
                    <div class="flex justify-between items-center mb-6 px-2">
                        <h2 class="font-black text-gray-500 dark:text-gray-400 uppercase text-xs tracking-widest">{{ $label }}</h2>
                        <span class="text-xs font-black text-gray-400 bg-white dark:bg-gray-800 px-2.5 py-1 rounded-lg shadow-sm">
                            {{ $tasks->where('status', $status)->count() }}
                        </span>
                    </div>
                    
                    <div class="space-y-4 overflow-y-auto custom-scrollbar pr-2" style="max-height: calc(100vh - 250px);">
                        @forelse($tasks->where('status', $status) as $task)
                        <div class="p-6 rounded-[2rem] border-l-[8px] transition-all group hover:shadow-xl shadow-sm relative bg-white dark:bg-gray-900 border-gray-100 dark:border-gray-800
                            {{ $task->priority == 'asap' ? 'border-l-red-500' : ($task->priority == 'high' ? 'border-l-orange-500' : 'border-l-blue-500') }}">
                            
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-[10px] font-black uppercase tracking-widest {{ $task->priority == 'asap' ? 'text-red-500' : ($task->priority == 'high' ? 'text-orange-500' : 'text-blue-500') }}">
                                    {{ $task->priority }}
                                </span>
                                
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="group/trash p-1 outline-none">
                                        <svg class="w-4 h-4 text-gray-300 dark:text-gray-600 group-hover/trash:text-red-500 dark:group-hover/trash:text-red-400 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <h3 class="font-black text-gray-800 dark:text-gray-100 text-lg mb-2 leading-tight">{{ $task->title }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-10 leading-relaxed line-clamp-3">
                                {{ $task->description }}
                            </p>
                            
                            <div class="flex justify-between items-center mt-4">
                                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-[10px] font-black bg-gray-50 dark:bg-gray-800 rounded-lg px-2 py-1 text-gray-500 dark:text-gray-400 border-none outline-none cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                        <option value="new" {{ $task->status == 'new' ? 'selected' : '' }}>MOVE TO NEW</option>
                                        <option value="progress" {{ $task->status == 'progress' ? 'selected' : '' }}>IN PROGRESS</option>
                                        <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>COMPLETED</option>
                                    </select>
                                </form>
                                
                                <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 italic">
                                    {{ $task->due_date }}
                                </span>
                            </div>
                        </div>
                        @empty
                            <div class="text-center py-10 opacity-30 italic text-sm dark:text-white">No tasks here</div>
                        @endforelse
                    </div>
                </div>
                @endforeach
            </div>
        </main>
    </div>

    <div x-show="openAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" x-cloak>
        <div class="bg-white dark:bg-gray-900 w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl transition-all" @click.away="openAddModal = false">
            <h2 class="text-3xl font-black mb-8 dark:text-white">Create Task</h2>
            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="title" placeholder="Title" required class="w-full p-4 bg-gray-50 dark:bg-gray-950 dark:text-white rounded-2xl outline-none border-none">
                <textarea name="description" placeholder="Description" rows="3" class="w-full p-4 bg-gray-50 dark:bg-gray-950 dark:text-white rounded-2xl outline-none border-none"></textarea>
                <div class="grid grid-cols-2 gap-4">
                    <select name="priority" class="p-4 bg-gray-50 dark:bg-gray-950 dark:text-white rounded-2xl border-none">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="asap">ASAP</option>
                    </select>
                    <input type="date" name="due_date" class="p-4 bg-gray-50 dark:bg-gray-950 dark:text-white rounded-2xl border-none">
                </div>
                <div class="flex justify-end pt-4 gap-4">
                    <button type="button" @click="openAddModal = false" class="font-bold text-gray-400">Cancel</button>
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-2xl font-black shadow-lg">Save Task</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>