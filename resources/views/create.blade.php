<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black p-10">

    <div class="flex flex-col items-center justify-center mt-10">
        
        <div class="bg-gray-200 p-6 rounded-lg w-full max-w-md shadow-sm border border-gray-300">
            <h2 class="text-lg font-bold mb-4 text-center text-gray-800">Create New Course</h2>
            
            <form method="POST" action="{{ route('courses.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Course Title</label>
                    <input type="text" id="title" name="title" class="w-full p-2 border border-gray-300 rounded bg-white text-black focus:outline-none focus:border-blue-500" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Course Description</label>
                    <textarea id="description" name="description" rows="3" class="w-full p-2 border border-gray-300 rounded bg-white text-black focus:outline-none focus:border-blue-500" required></textarea>
                </div>
                
                <button type="submit" class="w-full bg-gray-400 hover:bg-gray-500 text-gray-800 font-bold py-2 rounded border border-gray-400">Save</button>
            </form>
        </div>

        <div class="mt-4">
            <a href="{{ route('courses.index') }}" class="text-blue-600 hover:underline">Back to List</a>
        </div>

    </div>

</body>
</html>