<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100 min-h-screen">
    <div class="container mx-auto py-12 px-4">
        <!-- Header -->
        <div class="mb-12 text-center">
            <h1 class="text-5xl font-bold bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent mb-3">My Todo List</h1>
            <div class="flex justify-center gap-8 mt-6">
                <div class="bg-white rounded-xl shadow-lg px-6 py-3">
                    <p class="text-gray-600 text-sm">Completed</p>
                    <p class="text-2xl font-bold text-pink-600">{{ $completedCount }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-lg px-6 py-3">
                    <p class="text-gray-600 text-sm">Total</p>
                    <p class="text-2xl font-bold text-rose-600">{{ $totalCount }}</p>
                </div>
            </div>
            @if($totalCount > 0)
                <div class="mt-6 w-full max-w-xs mx-auto bg-white rounded-full p-2 shadow-md">
                    <div class="bg-gradient-to-r from-pink-400 to-rose-400 rounded-full h-2" style="width: {{ ($completedCount / $totalCount) * 100 }}%"></div>
                </div>
            @endif
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-8 p-4 bg-green-100 border-2 border-green-400 text-green-700 rounded-xl shadow-lg">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- Create Todo Button -->
        <div class="mb-8 flex justify-center">
            <a href="{{ route('todos.create') }}" class="bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition transform hover:scale-105">
                ✨ Add New Todo
            </a>
        </div>

        <!-- Todos List -->
        <div class="space-y-5 max-w-3xl mx-auto">
            @forelse($todos as $todo)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition p-6 {{ $todo->completed ? 'border-2 border-green-300' : 'border-2 border-pink-200' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <!-- Toggle Completion -->
                            <div class="flex items-start gap-4">
                                <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="pt-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="focus:outline-none transform hover:scale-110 transition">
                                        @if($todo->completed)
                                            <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        @else
                                            <svg class="w-6 h-6 text-pink-300 hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @endif
                                    </button>
                                </form>

                                <div class="flex-1">
                                    <h3 class="text-lg font-bold {{ $todo->completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                        {{ $todo->title }}
                                    </h3>
                                    @if($todo->description)
                                        <p class="text-gray-600 mt-2 {{ $todo->completed ? 'line-through text-gray-400' : '' }}">
                                            {{ $todo->description }}
                                        </p>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-3 space-y-1">
                                        <div>📅 Created {{ $todo->created_at->diffForHumans() }}</div>
                                        @if($todo->completed_at)
                                            <div class="text-green-600 font-semibold">✅ Completed {{ $todo->completed_at->diffForHumans() }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2 ml-4 flex-shrink-0">
                            <a href="{{ route('todos.edit', $todo) }}" class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-4 rounded-lg transition transform hover:scale-105 text-sm">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline" onsubmit="return confirm('Delete this todo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2 px-4 rounded-lg transition transform hover:scale-105 text-sm">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center border-2 border-pink-200">
                    <svg class="w-20 h-20 text-pink-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent mb-2">No todos yet!</h3>
                    <p class="text-gray-500 mb-6">Create your first todo to get started on your journey.</p>
                    <a href="{{ route('todos.create') }}" class="bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-bold py-3 px-8 rounded-xl transition transform hover:scale-105 inline-block shadow-lg">
                        ✨ Create First Todo
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
