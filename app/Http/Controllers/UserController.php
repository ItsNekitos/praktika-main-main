<?php

namespace App\Http\Controllers;

use App\Models\UserStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function UserStep(Request $request, $recipeid)
    {
        $step = UserStep::where('recipe_id', $recipeid)->where('user_id', Auth::user()->id)->first();
        if ($step) {
            $step->step_number = $request->step_number;
        } else {
            $step = new UserStep();
            $step->step_number = $request->step_number;
            $step->recipe_id = $recipeid;
            $step->user_id = Auth::user()->id;
        }
        $step->save();
        return response()->json(['massage' => 'ok']);
    }
    public function LoadStep($recipeid)
    {
        $step = UserStep::where('recipe_id', $recipeid)->where('user_id', Auth::user()->id)->first();
        return response()->json(['step_number' => $step]);
    }
}
