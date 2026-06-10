<?php

namespace App\Http\Controllers;


use App\Http\Requests\RecipeAddRequest;
use App\Http\Requests\RecipeEditRequest;
use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Http\Requests\UserLoginRequest;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\Concerns\Has;

class RecipeController extends Controller
{
    public function recipesHome(Request $request){
        $sort = json_decode($request->sort);
        $recipes = Recipe::with('category')->where(function ($query) use ($request) {
            if ($request->categories) {
                $cat = json_decode($request->categories);
                $query->whereIn('category_id', $cat);
            }
            if ($request->difficulty) {
                $query->where('difficulty', $request->difficulty);
            }
            if ($request->checkedTime) {
                $time = json_decode($request->checkedTime);
                $query->whereBetween('cooktime', $time);
            }
            if ($request->search) {
                $query->whereLike('name', '%' . $request->search . '%');
            }
        })->orderBy($sort->field, $sort->by)->paginate(4);
        return response()->json(["recipes"=>$recipes]);
    }
    public function recipeDetail($recipe)
    {
        $recipe = Recipe::where('id', $recipe)->with('steps')->first();
        return response()->json(['recipe' => $recipe]);
    }
    public function store(StoreRecipeRequest $request)
    {
        $recipe = new Recipe();
        $recipe->name = $request->recipe_name;
        $recipe->user_id = 1;
        $recipe->category_id = $request->category;
        $recipe->description = $request->recipe_description;
        $recipe->cooktime = $request->cooktime;
        $recipe->difficulty = $request->difficulty;
        $photo = Storage::disk("public")->putFile('/images', $request->photo);
        $recipe->photo = $photo;
        $recipe->save(); 
        return response()->json(['message' => 'ok', 'id' => $recipe->id]);
    }
    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        $recipe->name = $request->recipe_name;
        $recipe->user_id = 1;
        $recipe->category_id = $request->category;
        $recipe->description = $request->recipe_description;
        $recipe->cooktime = $request->cooktime;
        $recipe->difficulty = $request->difficulty;
        if ($request->photo) {
            $photo = Storage::disk("public")->putFile('/images', $request->photo);
            $recipe->photo = $photo;
        }
        $recipe->save();
        return response()->json(['message' => 'ok']);
    }
    public function destroy($id)
    {
       $recipe = Recipe::where('id', $id);
       $recipe->delete();
       return response()->json(['message' => 'ok']);
    }
}