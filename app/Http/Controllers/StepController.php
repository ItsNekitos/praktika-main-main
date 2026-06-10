<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStepRequest;
use App\Http\Requests\UpdateStepRequest;
use App\Models\Recipe;
use App\Models\RecipeStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StepController extends Controller
{
    public function show($recipe_id)
    {
        return RecipeStep::where("recipe_id", $recipe_id)->get();
    }
    public function store(StoreStepRequest $request, $recipe)
    {
        $step = new RecipeStep();
        $step->recipe_id = $recipe;
        $step->stepnumber = $request->stepnumber;
        $step->description = $request->step_description;
        if ($request->step_photo) {
            $photo = Storage::disk("public")->putFile('/images', $request->step_photo);
            $step->image = $photo;
        } else {
            $step->image = 'images/404.png';
        }
        $step->save();
        return response()->json(['message' => 'ok']);
    }
    public function destroy($id)
    {
        $step = RecipeStep::where('id', $id);
        $step->delete();
        return response()->json(['message' => 'ok']);
    }
    public function update(UpdateStepRequest $request, RecipeStep $step)
    {
        $step->recipe_id = $request->recipe_id;
        $step->description = $request->step_description_edit;
        if ($request->step_photo_edit) {
            $photo = Storage::disk("public")->putFile('/images', $request->step_photo_edit);
            $step->image = $photo;
        }
        $step->save();
        return response()->json(['message' => 'ok']);
    }
}
