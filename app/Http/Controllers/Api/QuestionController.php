<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
// use App\Http\Controllers\Api\DB;

class QuestionController extends Controller
{
    // Ready for the future, but not currently activated
    
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'answers' => 'required|array',
            'correct_answer_index' => 'required|integer|min:1|max:' . (count($request->answers) - 1),
        ]);
    $question = Question::create([
        'question' => $request->question,
        'answers' => $request->answers,
         'correct_answer_index' => $request->correct_answer_index,
    ]);

    return response()->json([
        'message' => 'Question Created!!?',
        'data' => $question,
    ], 201);

    }

    public function index(Request $request)
    {
        $query = Question::with('answers');

        if ($request->has('category')) {
            $query->where('category_id', $request->query('category'));
    }

        return response()->json($query->get());
    }

    public function show($id)
    {
        $question = Question::find($id);

        if(!$question) {
            return response()->json(['message' => 'Question not found!?'], 404);
        }
        return response()->json($question);
    }

    public function update(Request $request, $id)
    {
        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'Question not found!?'], 404);
        }

        $request->validate([
            'question' => 'sometimes|string',
            'answers' => 'sometimes|array|min:2',
            'correct_answer_index' => [
                'sometimes', 'integer', 'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->has('answers') && is_array($request->answers) && $value >= count($request->answers)) {
                        $fail('Pasirinktas teisingas atsakymas neegzistuoja');
                    }
                }
            ]
            ]);
        $question->update($request->only(['question', 'answers', 'correct_answers_index']));

        return response()->json([
            'message' => 'question update?!',
            'data' => $question,
        ]);
    }

    public function destroy($id)
    {
        $question = Question::find($id);

        if(!$question) {
            return response()->json(['message' => 'Question not found!?'], 404);
        }

        $question->delete();
        return response()->json(['message' => 'Question successfully removed!?']);
    }
}
