<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-10 rounded-2xl shadow-xl w-full max-w-lg text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">School Management Dashboard</h1>
        <div class="space-y-6">
            <a href="{{ route('students.index') }}" class="block w-full bg-blue-600 text-white font-bold py-4 px-6 rounded-lg text-xl hover:bg-blue-700 transition duration-300 transform hover:scale-105 shadow-lg">
                Manage Students
            </a>
            <a href="{{ route('teachers.index') }}" class="block w-full bg-purple-600 text-white font-bold py-4 px-6 rounded-lg text-xl hover:bg-purple-700 transition duration-300 transform hover:scale-105 shadow-lg">
                Manage Teachers
            </a>
        </div>
    </div>
</body>
</html>
