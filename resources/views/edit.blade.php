<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black p-10">

    <div class="flex flex-col items-center justify-center mt-10">
        
        <div class="bg-gray-200 p-6 rounded-lg w-full max-w-md shadow-sm border border-gray-300">
            <h2 class="text-lg font-bold mb-4 text-center text-gray-800">Edit Course</h2>
            
            <form method="POST" action="{{ route('courses.update', $course->id) }}">
                @csrf
                @method('PATCH')
                
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Course Title</label>
                    <input type="text" id="title" name="title" value="{{ $course->title }}" class="w-full p-2 border border-gray-300 rounded bg-white text-black focus:outline-none focus:border-blue-500" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Course Description</label>
                    <textarea id="description" name="description" rows="3" class="w-full p-2 border border-gray-300 rounded bg-white text-black focus:outline-none focus:border-blue-500" required>{{ $course->description }}</textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-gray-400 hover:bg-gray-500 text-gray-800 font-bold py-2 rounded border border-gray-400">Update</button>
                    <button form="delete-course-form" type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold px-4 py-2 rounded">Delete</button>
                </div>
            </form>

            <form method="POST" action="{{ route('courses.destroy', $course->id) }}" id="delete-course-form" class="hidden">
                @csrf
                @method("DELETE")
            </form>
        </div>

        <div class="mt-4">
            <a href="{{ route('courses.index') }}" class="text-blue-600 hover:underline">Cancel</a>
        </div>

    </div>

</body>
</html>