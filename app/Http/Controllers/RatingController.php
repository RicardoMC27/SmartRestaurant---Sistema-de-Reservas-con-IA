<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Rating;

class RatingController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'dish_id' => ['required','exists:dishes,id'],
            'score'   => ['required','integer','between:1,5']
        ]);
        Rating::updateOrCreate(
            ['user_id'=>Auth::id(),'dish_id'=>$request->dish_id],
            ['score'=>$request->score]
        );
        return back();
    }
}
