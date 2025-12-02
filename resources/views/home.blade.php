<!DOCTYPE html>
<html>
<head>
    <title>Quiz Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-xl">

    @if(!session('username'))
        <h1 class="text-2xl font-bold mb-4 text-center">Enter Your Name</h1>

        <form action="{{ route('save.name') }}" method="POST">
            @csrf
            <input type="text" name="username" placeholder="Your Name"
                   class="w-full border p-2 rounded-lg mb-4" required>
            <button class="w-full bg-blue-600 text-white p-2 rounded-lg">Continue</button>
        </form>
    @else
        <h1 class="text-xl mb-4">Welcome, <b>{{ session('username') }}</b></h1>

        <h2 class="text-xl font-bold mb-3">Select Quiz Category</h2>

        @foreach($categories as $cat)
            <a href="/quiz/{{ $cat }}"
               class="block p-3 mb-3 text-white bg-blue-600 rounded-lg text-center hover:bg-blue-700">
                {{ $cat }}
            </a>
        @endforeach

        <a href="/leaderboard" class="block mt-4 text-blue-600 underline text-center">View Leaderboard</a>

        <!-- Change Name Form -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg shadow-sm">
            <h3 class="font-semibold mb-2">Change Name</h3>
            <form method="POST" action="{{ route('save.name') }}">
                @csrf
                <input type="text" name="username" placeholder="Enter new name"
                       class="w-full border p-2 rounded-lg mb-2" required>
                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
                    Save New Name
                </button>
            </form>
        </div>
    @endif

</div>
</body>
</html>
