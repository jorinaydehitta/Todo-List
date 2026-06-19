<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100 min-h-screen">
    <div class="container mx-auto py-12 px-4">
        <div class="max-w-2xl mx-auto">
            <!-- Back Button -->
            <a href="{{ route('todos.index') }}" class="text-pink-600 hover:text-pink-800 mb-8 inline-block font-semibold flex items-center gap-2 transition">
                ← Back to Todo List
            </a>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-10 border-2 border-pink-200">
                <h1 class="text-4xl font-bold bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent mb-8">✏️ Edit Todo</h1>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-8 p-5 bg-red-100 border-2 border-red-400 text-red-700 rounded-xl">
                        <p class="font-bold mb-3">⚠️ Please fix the following errors:</p>
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-7">
                    @csrf
                    @method('PUT')

                    <!-- Title Field -->
                    <div>
                        <label for="title" class="block text-gray-800 font-bold mb-3 text-lg">
                            What's on your mind? <span class="text-red-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            placeholder="e.g., Buy groceries, Finish project..."
                            class="w-full px-5 py-3 border-2 border-pink-200 rounded-xl focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 {{ $errors->has('title') ? 'border-red-500' : '' }}"
                            value="{{ old('title', $todo->title) }}"
                            required
                        />
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label for="description" class="block text-gray-800 font-bold mb-3 text-lg">
                            Add some details (optional)
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Share more details about your todo... This helps you remember why it matters!"
                            rows="6"
                            class="w-full px-5 py-3 border-2 border-pink-200 rounded-xl focus:outline-none focus:border-pink-500 focus:ring-2 focus:ring-pink-200 resize-none"
                        >{{ old('description', $todo->description) }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-6">
                        <button
                            type="submit"
                            class="bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-bold py-3 px-8 rounded-xl transition transform hover:scale-105 shadow-lg"
                        >
                            💾 Update Todo
                        </button>
                        <a
                            href="{{ route('todos.index') }}"
                            class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-8 rounded-xl transition transform hover:scale-105 shadow-lg"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
