<template>
    <article class="post">
        <img style="border-radius: 5px" :src="PUBLIC + recipe.photo" alt="" />
        <p
            v-if="recipe.difficulty == 'Средне'"
            style="
                color: white;
                background-color: rgb(255, 155, 0);
                width: 25%;
                height: 4%;
                border-radius: 5px;
                display: flex;
                justify-content: center;
                align-items: center;
            "
        >
            {{ recipe.difficulty }}
        </p>
        <p
            v-if="recipe.difficulty == 'Легко'"
            style="
                color: white;
                background-color: rgb(55, 255, 55);
                width: 20%;
                height: 4%;
                border-radius: 5px;
                display: flex;
                justify-content: center;
                align-items: center;
            "
        >
            {{ recipe.difficulty }}
        </p>
        <p
            v-if="recipe.difficulty == 'Сложно'"
            style="
                color: white;
                background-color: rgb(255, 55, 55);
                width: 25%;
                height: 4%;
                border-radius: 5px;
                display: flex;
                justify-content: center;
                align-items: center;
            "
        >
            {{ recipe.difficulty }}
        </p>
        <p style="color: rgb(66, 66, 66); margin-top: 10px">Время готовки рецепта: {{ recipe.cooktime }} мин.</p>
        <p style="margin-top: 10px">
            {{ recipe.description }}
        </p>
        <div id="ingredients">
            <h2 style="margin-top: 10px">Ингредиенты</h2>
            <table>
                <tr>
                    <td>
                        <h4>Название</h4>
                    </td>
                    <td>
                        <h4>Количество</h4>
                    </td>
                </tr>
                <tr v-for="ingredient in ingredients">
                    <td>{{ ingredient.ingredient.name }}</td>
                    <td>{{ ingredient.quantity }} ({{ ingredient.ingredient.unit }})</td>
                </tr>
            </table>
        </div>
        <footer class="recipebuttons">
            <a v-if="user.role == 'admin'" href="#" @click.prevent="changePage('EditPage', recipe.id)">Редактирвать</a>
            <a v-if="user.role == 'admin'" href="#" class="recipedel" @click.prevent="deleteRecipe">Удалить</a>
        </footer>
    </article>
</template>

<script>
export default {
    name: 'RecipeDetailComponent',
    props: ['recipe', 'PUBLIC', 'ingredients', 'changePage', 'deleteRecipe', 'user'],
};
</script>
