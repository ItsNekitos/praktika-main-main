<template>
    <div id="recipeslist">
        <div id="recipescards">
            <template v-for="recipe in recipes.data">
                <RecipeCardComponent :favorite="favorite" :changePage="changePage" :recipe="recipe" :isUser="isUser" :PUBLIC="PUBLIC" />
            </template>
        </div>
        <div id="pagination" style="display: flex; align-items: center; justify-content: center; margin-top: 10px;">
            <a class="greyborder" style="margin-right: 10px; padding: 5px;" v-if="page > 1" href="#" @click.prevent="recipesHome(page - 1)"><<< Предыдущая страница</a>
            <a class="greyborder" style="margin-left: 10px; padding: 5px;" v-if="page < last_page" href="#" @click.prevent="recipesHome(page + 1)">Следущая страница >>></a>
        </div>
    </div>
</template>

<script>
import RecipeCardComponent from './RecipeCardComponent.vue';

export default {
    name: 'RecipeListComponent',
    props: ['recipes', 'changePage', 'PUBLIC', 'server', 'isUser', 'recipesHome', 'page', 'last_page'],
    components: {
        RecipeCardComponent,
    },
    methods: {
        favorite(recipeid) {
            this.server('favorite/' + recipeid, 'POST')
                .then((result) => {
                    console.log(result);
                    if (result.message == 'ok') {
                        alert('Рецепт был добавлен в избранное');
                    }
                })
                .catch((error) => console.log('error', error));
        },
    },
};
</script>
