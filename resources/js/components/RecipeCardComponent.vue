<template>
    <article class="recipe greyborder" style="margin-left: 50px;">
        <header>
            <a href="#" @click.prevent="changePage('RecipePage', recipe.id)" class="image featured"><img width="100%" height="250px" :src="PUBLIC + recipe.photo" alt="" /></a>
            <div class="title" style="padding-left: 10px;">
                <h2>
                    <a href="#" @click.prevent="changePage('RecipePage', recipe.id)">{{ recipe.name }}</a>
                </h2>
                <p style="font-size: 16px; color: rgb(125, 125, 125); margin-top: 5px;">{{ recipe.category.name }} | {{ recipe.cooktime }} мин.</p>
                <p v-if="recipe.difficulty == 'Средне'" style="color: white; background-color: rgb(255, 155, 0); width: 25%; border-radius: 5px; display: flex; justify-content: center; margin-top: 5px;">{{ recipe.difficulty }}</p>
                <p v-if="recipe.difficulty == 'Легко'" style="color: white; background-color: rgb(55, 255, 55); width: 20%; border-radius: 5px; display: flex; justify-content: center;">{{ recipe.difficulty }}</p>
                <p v-if="recipe.difficulty == 'Сложно'" style="color: white; background-color: rgb(255, 55, 55); width: 25%; border-radius: 5px; display: flex; justify-content: center;">{{ recipe.difficulty }}</p>
            </div>
        </header>
        <footer>
            <a href="#" style="display: flex; align-items: center; justify-content: center; border-radius: 5px;" @click.prevent="changePage('RecipePage', recipe.id)" class="button big">Посмотреть</a>
            <a href="#" id="favoritebutton" v-if="isUser == true" @click.prevent="favorite(recipe.id)" style="display: flex; align-items: center; justify-content: center; border-radius: 5px;">В избранное</a>
        </footer>
    </article>
</template>

<script>
export default {
    name: 'RecipeCardComponent',
    props: ['recipe', 'PUBLIC', 'changePage', 'favorite', 'isUser'],
};
</script>
