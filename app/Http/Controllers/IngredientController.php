<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeIngredientRequest;
use App\Http\Requests\StoreIngredientRequest;
use App\Models\Ingredient;
use App\Models\RecipeIngredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function getRecipeIngredient($recipe_id)
    {
        return RecipeIngredient::where('recipe_id', $recipe_id)->with('ingredient')->get();
    }
    public function getIngredients()
    {
        return Ingredient::all();
    }

    public function index()
    {
        return RecipeIngredient::with('ingredient')->get();
    }
    public function store(StoreIngredientRequest $request)
    {
        $ingredient = new Ingredient();
        $ingredient->name = $request->ingredient_name;
        $ingredient->unit = $request->unit;
        $ingredient->save(); 
        return response()->json(['message' => 'ok']);
    }
    public function storerecipeingredient(RecipeIngredientRequest $request)
    {
        $ingredient = new RecipeIngredient();
        $ingredient->recipe_id = $request->recipe_id;
        $ingredient->ingredient_id = $request->ingredient_category;
        $ingredient->quantity = $request->quantity;
        $ingredient->save(); 
        return response()->json(['message' => 'ok']);
    }
    public function recipeingredientdelete($id)
    {
       $recipeingredient = RecipeIngredient::where('id', $id);
       $recipeingredient->delete();
       return response()->json(['message' => 'ok']);
    }
}
