<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Http\Requests\StoreFavoriteRequest;
use App\Http\Requests\UpdateFavoriteRequest;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($recipeid)
    {
        $favorite = new Favorite();
        $favorite->recipe_id = $recipeid;
        $favorite->user_id = Auth::user()->id;
        $favorite->save();
        return response()->json(["message"=>'ok']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFavoriteRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return response()->json(["favorites"=>Favorite::where('user_id', Auth::user()->id)->with('recipe.category')->paginate(4)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Favorite $favorite)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFavoriteRequest $request, Favorite $favorite)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($recipeid)
    {
       $favorites = Favorite::where('recipe_id', $recipeid)->where('user_id', Auth::user()->id);
       return $favorites->delete();
    }
}
