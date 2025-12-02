<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Leaderboard</h1>

    @forelse($records as $r)
        <div class="p-3 border-b">
            Name: <b>{{ $r['name'] ?? 'Guest' }}</b> <br>
            Category: <b>{{ $r['category'] ?? 'Unknown' }}</b> <br>
            Score: <b>{{ $r['score'] ?? 0 }} / {{ $r['total'] ?? 0 }}</b> <br>
            Time: {{ $r['time'] ?? 'N/A' }}
        </div>
    @empty
        <p>No records yet.</p>
    @endforelse

    <a href="/" class="block mt-4 text-blue-600 underline">Back Home</a>
</div>

</body>
</html>
