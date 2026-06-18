<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black p-10">

    <div class="flex flex-col items-center justify-center mt-10">
        
        <div class="bg-gray-200 p-6 rounded-lg w-full max-w-md shadow-sm border border-gray-300 text-center">
            <h2 class="text-lg font-bold mb-3 text-gray-800">Course Details</h2>
            <div class="bg-white p-4 rounded border border-gray-300 text-left">
                <h3 class="font-bold text-gray-900 text-xl mb-1">{{ $course->title }}</h3>
                <p class="text-gray-700 text-sm">{{ $course->description }}</p>
            </div>
        </div>

        <div class="mt-4 flex gap-4">
            <a href="{{ route('courses.index') }}" class="text-blue-600 hover:underline">← Back to List</a>
            <a href="{{ route('courses.edit', $course->id) }}" class="text-yellow-600 hover:underline font-semibold">Edit This Course</a>
        </div>

    </div>

</body>
</html>