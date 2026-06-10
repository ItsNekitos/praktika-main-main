<template>
    <!-- Main -->
    <div id="mainrecipe" v-if="recipe">
        <div id="recipepage">
            <div class="sidediv"></div>
            <div id="recipecontent">
                <div style="width: 100%; height: 200px; display: flex; align-items: center; justify-content: center;">
                    <h1>Рецепт "{{ recipe.name }}"</h1>
                </div>
                <div id="mainblockrecipe">
                    <article class="post">
                        <img style="border-radius: 5px;" :src="PUBLIC + recipe.photo" alt="" />
                        <p v-if="recipe.difficulty == 'Средне'"
                            style="color: white; background-color: rgb(255, 155, 0); width: 25%; height: 4%; border-radius: 5px; display: flex; justify-content: center; align-items: center;">
                            {{ recipe.difficulty }}</p>
                        <p v-if="recipe.difficulty == 'Легко'"
                            style="color: white; background-color: rgb(55, 255, 55); width: 20%; height: 4%; border-radius: 5px; display: flex; justify-content: center; align-items: center;">
                            {{ recipe.difficulty }}</p>
                        <p v-if="recipe.difficulty == 'Сложно'"
                            style="color: white; background-color: rgb(255, 55, 55); width: 25%; height: 4%; border-radius: 5px; display: flex; justify-content: center; align-items: center;">
                            {{ recipe.difficulty }}</p>
                        <p style="color: rgb(66, 66, 66 ); margin-top: 10px;">
                            Время готовки рецепта: {{ recipe.cooktime }} мин.
                        </p>
                        <p style="margin-top: 10px;">
                            {{ recipe.description }}
                        </p>
                        <div id="ingredients">
                            <h2 style="margin-top: 10px;">Ингредиенты</h2>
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
                            <a v-if="user.role == 'admin'" href="#"
                                @click.prevent="changePage('EditPage', recipe.id)">Редактирвать</a>
                            <a v-if="user.role == 'admin'" href="#" class="recipedel"
                                @click.prevent="deleteRecipe">Удалить</a>
                        </footer>
                    </article>

                    <div id="stepdiv">
                        <div v-if="recipe.steps.length == 0">
                            <p>Администратор ещё не прописал шаги для рецепта</p>
                        </div>
                        <div v-if="recipe.steps.length != 0" id="steps">
                            <h2 style="margin: 10px;">Пошаговое приготовление</h2>
                            <div>
                                <h4>Шаг:</h4>
                                <p>{{ recipe.steps[step].stepnumber }} из {{ recipe.steps.length }}</p>
                                <h4>Описание шага:</h4>
                                <p>{{ recipe.steps[step].description }}</p>
                                <div style="display: flex; align-items: center; justify-content: center;">
                                    <img style="margin: 10px; border-radius: 5px;" :src="PUBLIC + recipe.steps[step].image" alt="" />
                                </div>
                            </div>
                            <div class="pagination">
                                <a v-if="recipe.steps[step].stepnumber != '1'"
                                    @click.prevent="stepChange('backward')">Назад</a>
                                <a v-if="recipe.steps[step].stepnumber <= recipe.steps.length - 1"
                                    @click.prevent="stepChange('forward')">Дальше</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sidediv"></div>
        </div>
    </div>
</template>
<script>
export default {
    name: 'RecipePage',
    props: ['pageId', 'server', 'PUBLIC', 'changePage', 'isUser', 'user'],
    data() {
        return {
            recipe: null,
            ingredients: [],
            errors: {},
            step: 0,
        };
    },
    mounted() {
        this.recipeDetail();
        this.getIngredientsRecipe();
    },
    methods: {
        recipeDetail() {
            this.server('recipeDetail/' + this.pageId)
                .then((result) => {
                    this.recipe = result.recipe;
                    this.isAdmin = result.isAdmin;
                    console.log(result);
                    if (this.isUser) {
                        this.LoadStep();
                    }
                })
                .catch((error) => console.log('error', error));
        },
        getIngredientsRecipe() {
            this.server('recipeIngredient/' + this.pageId)
                .then((result) => {
                    this.ingredients = result;
                })
                .catch((error) => console.log('error', error));
        },
        stepChange(where) {
            if (where == 'forward') {
                this.step = this.step + 1;
                if (this.isUser) {
                    this.UserStep();
                }
            }
            if (where == 'backward') {
                this.step = this.step - 1;
                if (this.isUser) {
                    this.UserStep();
                }
            }
        },
        UserStep() {
            let formdata = new FormData();
            formdata.append('step_number', this.step);
            this.server('UserStep/' + this.recipe.id, 'POST', formdata)
                .then((result) => {
                    this.step = step;
                })
                .catch((error) => console.log('error', error));
        },
        LoadStep() {
            this.server('LoadStep/' + this.recipe.id)
                .then((result) => {
                    this.step = result.step_number.step_number;
                })
                .catch((error) => console.log('error', error));
        },
        deleteRecipe() {
            this.server('deleteRecipe/' + this.recipe.id)
                .then((result) => {
                    this.changePage('HomePage');
                    console.log(result);
                })
                .catch((error) => console.log('error', error));
        },
    },
};
</script>
