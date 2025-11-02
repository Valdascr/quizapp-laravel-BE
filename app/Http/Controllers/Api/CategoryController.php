<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::all();
    }

    public function GetQuestionsByCategory($categoryId) 
    {
        $category = Category::with('questions.answers')->FindOrFail($categoryId);
        
        return response()->json($category->questions);
    }
}
