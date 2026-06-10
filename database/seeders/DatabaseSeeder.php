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
            "email" => 'admin@admin',
            "password" => 'admin',
            "role" => 'admin',
        ]);
        Category::create([
            "name" => 'Завтрак',
            "description" => 'Завтрак',
        ]);
        Category::create([
            "name" => 'Обед',
            "description" => 'Обед',
        ]);
        Category::create([
            "name" => 'Ужин',
            "description" => 'Ужин',
        ]);
        Category::create([
            "name" => 'Салат',
            "description" => 'Салат',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '2',
            "name" => 'Борщ',
            "description" => 'Борщ… Ну, кто его не знает? Его хоть раз в жизни пробовал каждый. У любой хозяйки свой рецепт борща, и именно его она считает правильным и единственно верным.',
            "cooktime" => '60',
            "difficulty" => 'Средне',
            "photo" => '/images/borsh.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '4',
            "name" => 'Салат Мимоза',
            "description" => 'Вкус этого салата у меня ассоциируется с детством.

На многие праздники мы готовили этот салат, и именно по такому рецепту, хотя вариаций приготовления салата — великое множество.',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/mimoza.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '2',
            "name" => 'Пельмени',
            "description" => 'Я долго могу рассказывать, какие это вкусные пельмени, но вы лучше приготовьте и попробуйте сами. Есть рецепты теста на воде, есть на молоке и воде, но мне больше всего нравится этот вариант.',
            "cooktime" => '20',
            "difficulty" => 'Легко',
            "photo" => '/images/pelmeni.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Яблочный пирог',
            "description" => 'Вкуснейший пирог!

Нежное тесто, ароматные, сочные яблоки и воздушный крем!

Можно подать пирог с шариком подтаявшего ванильного мороженого.

Из указанного количества ингредиентов получается 8–10 порций.',
            "cooktime" => '40',
            "difficulty" => 'Средне',
            "photo" => '/images/pirog.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Эклеры',
            "description" => 'Пирожные, знакомые, пожалуй, каждому.

Чтобы эклеры получились воздушными и полыми внутри, необходимо соблюдать несколько правил.

Очень важна консистенция теста. Так как яйца бывают разного размера, иногда достаточно 4 яйца, иногда необходимо 5 яиц. Готовое тесто должно быть эластичное, тяжело спадать с ложки.

Ставить эклеры надо в хорошо прогретую духовку, во время выпечки дверцу не открывать.

В качестве начинки можно использовать любой крем, по вкусу.

Из указанного количества ингредиентов получается 15–17 штук.',
            "cooktime" => '20',
            "difficulty" => 'Средне',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);
        Recipe::create([
            "user_id" => '1',
            "category_id" => '1',
            "name" => 'Салатик',
            "description" => 'ммм вкусный бурмалдатик',
            "cooktime" => '30',
            "difficulty" => 'Легко',
            "photo" => '/images/ekler.jpg',
        ]);

        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '1',
            "description" => 'Мясо залить водой.
Варить в течение 1.5 часов.',
            "image" => '/images/borsh_step1.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '2',
            "description" => 'Мясо нарезать небольшими кусочками.',
            "image" => '/images/borsh_step2.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '3',
            "description" => 'Добавить в бульон.',
            "image" => '/images/borsh_step3.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '4',
            "description" => 'Лук мелко нарезать.',
            "image" => '/images/borsh_step4.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '5',
            "description" => 'Морковь натереть на средней терке.',
            "image" => '/images/borsh_step5.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '6',
            "description" => 'Капусту нашинковать тонкой соломкой.',
            "image" => '/images/borsh_step6.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '7',
            "description" => 'Свеклу нарезать тонкой соломкой.',
            "image" => '/images/borsh_step7.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '8',
            "description" => 'Свеклу обжарить на растительном масле.',
            "image" => '/images/borsh_step8.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '9',
            "description" => 'Добавить уксус и томатную пасту (если паста густая, добавить немного воды).
Тушить в течение 5–7 минут.',
            "image" => '/images/borsh_step9.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '10',
            "description" => 'На растительном масле обжарить лук.',
            "image" => '/images/borsh_step10.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '11',
            "description" => 'Добавить морковь.
Обжарить.',
            "image" => '/images/borsh_step11.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '12',
            "description" => 'Картофель нарезать кубиками или брусочками.',
            "image" => '/images/borsh_step12.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '13',
            "description" => 'В кипящий бульон добавить картофель.
Посолить.',
            "image" => '/images/borsh_step13.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '14',
            "description" => 'Когда бульон закипит, добавить капусту.
Варить на небольшом огне в течение 5 минут.',
            "image" => '/images/borsh_step14.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '15',
            "description" => 'Добавить свеклу.
Варить в течение 10 минут.',
            "image" => '/images/borsh_step15.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '16',
            "description" => 'Добавить лук и морковь.',
            "image" => '/images/borsh_step16.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '17',
            "description" => 'Добавить лавровый лист.
Если необходимо, посолить, поперчить.',
            "image" => '/images/borsh_step17.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '18',
            "description" => 'Добавить чеснок, выдавленный через чеснокодавку.
Убрать с огня.
Дать настояться в течение 15–20 минут.',
            "image" => '/images/borsh_step18.jpg',
        ]);
        RecipeStep::create([
            "recipe_id" => '1',
            "stepnumber" => '19',
            "description" => 'Готовый борщ разлить по тарелкам.
Добавить сметану.
Посыпать зеленью.',
            "image" => '/images/borsh_step19.jpg',
        ]);
        Ingredient::create([
            "name" => 'Картофель',
            "unit" => 'гр.',
        ]);
        Ingredient::create([
            "name" => 'Капуста',
            "unit" => 'гр.',
        ]);
        Ingredient::create([
            "name" => 'Говядина',
            "unit" => 'гр.',
        ]);
        Ingredient::create([
            "name" => 'Свекла',
            "unit" => 'гр.',
        ]);
        Ingredient::create([
            "name" => 'Морковь',
            "unit" => 'гр.',
        ]);
        Ingredient::create([
            "name" => 'Томатная паста',
            "unit" => 'ст. л.',
        ]);
        Ingredient::create([
            "name" => 'Уксус',
            "unit" => 'ч. л.',
        ]);
        Ingredient::create([
            "name" => 'Чеснок',
            "unit" => 'зуб.',
        ]);
        Ingredient::create([
            "name" => 'Лавровый лист',
            "unit" => 'шт.',
        ]);
        Ingredient::create([
            "name" => 'Лук',
            "unit" => 'гр.',
        ]);
        Ingredient::create([
            "name" => 'Капуста',
            "unit" => 'гр.',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '1',
            "quantity" => '500',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '2',
            "quantity" => '300',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '3',
            "quantity" => '1000',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '4',
            "quantity" => '400',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '5',
            "quantity" => '200',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '6',
            "quantity" => '3',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '7',
            "quantity" => '1',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '8',
            "quantity" => '3',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '9',
            "quantity" => '2',
        ]);
        RecipeIngredient::create([
            "recipe_id" => '1',
            "ingredient_id" => '10',
            "quantity" => '200',
        ]);
    }
}
