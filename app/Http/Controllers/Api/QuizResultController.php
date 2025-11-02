<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\QuizResult;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class QuizResultController extends Controller
{
    public function store(request $request) 
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'score' => 'required|integer',
            'total' => 'required|integer',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $result = QuizResult::create([
            'user_id' => $userId,
            'category_id' => $validated['category_id'],
            'score' => $validated['score'],
            'total' => $validated['total'],
            'completed_at' => now(),
        ]);

        return response()->json($result, 201);
    }

    public function index()
    {
        $results = QuizResult::with('category')->where('user_id', Auth::id())->orderByDesc('completed_at')->get();

        return response()->json($results);
    }
}
