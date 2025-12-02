<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuizController extends Controller
{
    // Home page
    public function home()
    {
        $questions = json_decode(Storage::get('questions.json'), true);
        $categories = collect($questions)->pluck('category')->unique();
        return view('home', compact('categories'));
    }

    // Save or change username
    public function saveName(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50'
        ]);

        session(['username' => $request->username]);

        return redirect('/');
    }

    // Start quiz
    public function startQuiz($category)
    {
        $questions = json_decode(Storage::get('questions.json'), true);

        $filtered = array_values(array_filter($questions, fn($q) => $q['category'] == $category));

        shuffle($filtered);

        session([
            'quiz_questions' => $filtered,
            'category' => $category
        ]);

        return view('quiz', ['questions' => $filtered, 'category' => $category]);
    }

    // Submit quiz
    public function submit(Request $request)
    {
        $questions = session('quiz_questions');
        $score = 0;

        foreach ($questions as $index => $q) {
            if ($request->input("answer_$index") == $q['answer']) {
                $score++;
            }
        }

        $leaderboard = session('leaderboard', []);
        $leaderboard[] = [
            'name' => session('username', 'Guest'),
            'score' => $score,
            'total' => count($questions),
            'category' => session('category'),
            'time' => date('H:i:s')
        ];

        session(['leaderboard' => $leaderboard]);

        return view('result', [
            'score' => $score,
            'total' => count($questions),
            'category' => session('category')
        ]);
    }

    // Leaderboard
    public function leaderboard()
    {
        $data = session('leaderboard', []);
        return view('leaderboard', ['records' => $data]);
    }
}
