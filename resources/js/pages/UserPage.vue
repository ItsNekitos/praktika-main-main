<template>
    <UserProfileComponent :changePage="changePage" :PUBLIC="PUBLIC" :favoritesUser="favoritesUser" :favoriteDelete="favoriteDelete" :favorites="favorites"/>
    <!-- <div class="sidediv"></div>
    <div id="mainuser">
        <div id="mainblockuser">
            <div style="width: 100%; height: 100px; display: flex; align-items: center; justify-content: center;">
                <h1>Избранные рецепты</h1>
            </div>
            <div style="display: flex; flex-direction: row; align-items: center; justify-content: space-between;">
                <article class="recipeuser" v-for="value in favorites.data" :key="value.id">
                    <header>
                        <a href="#" @click.prevent="changePage('RecipePage', value.recipe.id)"
                            class="image featured"><img width="100%" height="250px" :src="PUBLIC + value.recipe.photo"
                                alt="" /></a>
                        <div class="title" style="padding-left: 10px;">
                            <h2>
                                <a href="#" @click.prevent="changePage('RecipePage', value.recipe.id)">{{
                                    value.recipe.name
                                    }}</a>
                            </h2>
                            <p style="font-size: 16px; color: rgb(125, 125, 125); margin-top: 5px;">{{
                                value.recipe.category.name }} |
                                {{ value.recipe.cooktime }} мин.</p>
                            <p v-if="value.recipe.difficulty == 'Средне'"
                                style="color: white; background-color: rgb(255, 155, 0); width: 25%; border-radius: 5px; display: flex; justify-content: center; margin-top: 5px;">
                                {{ value.recipe.difficulty }}</p>
                            <p v-if="value.recipe.difficulty == 'Легко'"
                                style="color: white; background-color: rgb(55, 255, 55); width: 20%; border-radius: 5px; display: flex; justify-content: center;">
                                {{ value.recipe.difficulty }}</p>
                            <p v-if="value.recipe.difficulty == 'Сложно'"
                                style="color: white; background-color: rgb(255, 55, 55); width: 25%; border-radius: 5px; display: flex; justify-content: center;">
                                {{ value.recipe.difficulty }}</p>
                            <p style="margin-bottom: 10px;">{{ value.recipe.description }}</p>
                        </div>
                    </header>
                    <footer class="recipebuttonsuser">
                        <a href="#" @click.prevent="changePage('RecipePage', value.recipe.id)"
                            class="button big">Посмотреть</a>
                        <a class="recipedel" href="#" @click.prevent="favoriteDelete(value.recipe.id)">Удалить</a>
                    </footer>
                </article>
            </div>
            <div class="pagination">
                <a v-if="page > 1" href="#" @click.prevent="favoritesUser(page - 1)">Назад</a>
                <a v-if="page < last_page" href="#" @click.prevent="favoritesUser(page + 1)">Дальше</a>
            </div>
        </div>
    </div>
    <div class="sidediv"></div> -->
</template>
<script>
import UserProfileComponent from '@/components/UserProfileComponent.vue';

export default {
    name: 'UserPage',
    props: ['pageId', 'server', 'PUBLIC', 'changePage'],
    data() {
        return {
            favorites: {
                data: [],
            },
            page: 1,
            last_page: 1,
        };
    },
    components: {
        UserProfileComponent,
    },
    mounted() {
        this.favoritesUser();
    },
    methods: {
        favoritesUser(page = 1) {
            let formdata = new FormData();
            this.server('favoritesUser?page=' + page, 'GET', formdata)
                .then((result) => {
                    this.favorites = result.favorites;
                    this.page = result.favorites.current_page;
                    this.last_page = result.favorites.last_page;
                    console.log(result);
                })
                .catch((error) => console.log('error', error));
        },
        favoriteDelete(recipeid) {
            this.server('favoriteDelete/' + recipeid)
                .then((result) => {
                    this.favorites = result.favorites;
                    console.log(result);
                })
                .catch((error) => console.log('error', error));
        }
    },
};
</script>
