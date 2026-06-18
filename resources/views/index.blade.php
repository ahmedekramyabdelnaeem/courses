<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black p-10">

    <div class="flex flex-col items-center justify-center mt-10">
        
        <div class="bg-gray-200 p-6 rounded-lg w-full max-w-md shadow-sm text-center border border-gray-300">
            <h1 class="text-xl font-bold mb-4 text-gray-800">Welcome to My Courses</h1>
            
            <div class="space-y-2 text-left">
                @foreach($courses as $course)
                    <div class="p-3 bg-white rounded border border-gray-300 flex justify-between items-center">
                        <div>
                            <strong class="text-gray-900 block font-bold">{{ $course->title }}</strong>
                            <span class="text-gray-600 text-sm block mt-0.5">{{ $course->description }}</span>
                        </div>
                        <div class="flex gap-2 flex-shrink-0">
                            <a href="{{ route('courses.show', $course->id) }}" class="text-blue-600 hover:underline text-sm">View</a>
                            <a href="{{ route('courses.edit', $course->id) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('courses.create') }}" class="text-blue-600 hover:underline font-bold text-lg">+ Add New Course</a>
        </div>

    </div>

</body>
</html>