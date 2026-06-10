<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::create([
            "email"=>'admin@admin',
            "password"=>'admin',
            "role"=>'admin',
        ]);
        Category::create([
            "name"=>'Завтрак',
            "description"=>'Завтрак',
        ]);
        Category::create([
            "name"=>'Обед',
            "description"=>'Обед',
        ]);
        Category::create([
            "name"=>'Ужин',
            "description"=>'Ужин',
        ]);
        Recipe::create([
            "user_id"=>'1',
            "category_id"=>'2',
            "name"=>'Борщ',
            "description"=>'ммм вкусный борщик',
            "cooktime"=>'60',
            "difficulty"=>'Средне',
            "photo"=>'/images/borsh.jpg',
        ]);
        Recipe::create([
            "user_id"=>'1',
            "category_id"=>'2',
            "name"=>'Соляночка',
            "description"=>'ммм вкусный соляночка',
            "cooktime"=>'30',
            "difficulty"=>'Легко',
            "photo"=>'/images/solyanka.jpg',
        ]);
        Recipe::create([
            "user_id"=>'1',
            "category_id"=>'2',
            "name"=>'Чебречки',
            "description"=>'ммм вкусный чебрек',
            "cooktime"=>'10',
            "difficulty"=>'Легко',
            "photo"=>'/images/cheburek.jpg',
        ]);
        Recipe::create([
            "user_id"=>'1',
            "category_id"=>'1',
            "name"=>'Салатик',
            "description"=>'ммм вкусный бурмалдатик',
            "cooktime"=>'30',
            "difficulty"=>'Легко',
            "photo"=>'/images/salatikburmaldatik.jpg',
        ]);
        RecipeStep::create([
            "recipe_id"=>'1',
            "stepnumber"=>'1',
            "description"=>'Приготовьте продукты',
            "image"=>'/images/borsh.jpg',
        ]);
        RecipeStep::create([
            "recipe_id"=>'1',
            "stepnumber"=>'2',
            "description"=>'Нарежьте овощи',
            "image"=>'/images/borsh.jpg',
        ]);
        RecipeStep::create([
            "recipe_id"=>'1',
            "stepnumber"=>'3',
            "description"=>'Наберите в кастрюлю 2 литра воды',
            "image"=>'/images/borsh.jpg',
        ]);
        Ingredient::create([
            "name"=>'Картофель',
            "unit"=>'гр.',
        ]);
        Ingredient::create([
            "name"=>'Лук',
            "unit"=>'гр.',
        ]);
        Ingredient::create([
            "name"=>'Капуста',
            "unit"=>'гр.',
        ]);
        RecipeIngredient::create([
            "recipe_id"=>'1',
            "ingredient_id"=>'1',
            "quantity"=>'800',
        ]);
        RecipeIngredient::create([
            "recipe_id"=>'1',
            "ingredient_id"=>'2',
            "quantity"=>'100',
        ]);
        RecipeIngredient::create([
            "recipe_id"=>'1',
            "ingredient_id"=>'3',
            "quantity"=>'400',
        ]);
    }
}
