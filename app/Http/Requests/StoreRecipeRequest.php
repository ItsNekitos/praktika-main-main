<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRecipeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "recipe_name"=>"required|min:3|unique:recipes,name",
            "category"=>"required",
            "recipe_description"=>"required|min:3",
            "cooktime"=>"required",
            "difficulty"=>"required",
            "photo"=>"required",
        ];
    }
}
