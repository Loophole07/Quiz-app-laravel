<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-xl text-center">

    <h1 class="text-3xl font-bold">Result</h1>

    <h2 class="mt-4 text-xl">
        {{ session('username') }}, your score:
        <span class="font-bold text-blue-600">{{ $score }} / {{ $total }}</span>
    </h2>

    <a href="/" class="mt-6 block text-blue-600 underline">Back to Categories</a>
    <a href="/leaderboard" class="mt-2 block text-green-600 underline">View Leaderboard</a>

</div>

</body>
</html>
