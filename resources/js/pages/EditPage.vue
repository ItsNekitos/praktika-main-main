<template>
    <!-- Main -->
    <div id="mainadmin" v-if="isLoad">
        <h1>Редактирование рецепта: "{{ recipe.name }}"</h1>
        <div
            style="display: flex; flex-direction: row; align-items: center; justify-content: center; margin-top: 25px;">
            <a class="greyborder"
                style="width: 200px; height: 40px; margin-right: 10px; display: flex; align-items: center; justify-content: center;"
                href="" @click.prevent="toeditwhat('recipe')">Редактировать рецепт</a>
            <a class="greyborder"
                style="width: 220px; height: 40px; margin-right: 10px; display: flex; align-items: center; justify-content: center;"
                href="" @click.prevent="toeditwhat('ingredient')">Редактировать ингредиенты</a>
            <a class="greyborder"
                style="width: 200px; height: 40px; display: flex; align-items: center; justify-content: center;" href=""
                @click.prevent="toeditwhat('step')">Редактировать шаги</a>
        </div>
        <article v-if="toedit == 'recipe'" class="adminpanel greyborder" style="padding: 50px;">
            <h1>Редактировать рецепт</h1>

            <p style="margin-top: 25px;">Название рецета</p>
            <input type="text" v-model="recipe_name" placeholder="Название рецепта" /><br />
            <p class="red" v-if="errors.recipe_name">
                {{ errors.recipe_name.join('. ') }}
            </p>
            <p style="margin-top: 25px;" type="text">Выберите категорию</p><br />
            <select v-model="category">
                <option v-for="cat in categories" type="radio" :value="cat.id">{{ cat.name }}</option>
            </select>
            <p class="red" v-if="errors.category">
                {{ errors.category.join('. ') }}
            </p>

            <p style="margin-top: 25px;">Описание рецета</p>
            <input type="text" v-model="recipe_description" placeholder="Описание" /><br />
            <p class="red" v-if="errors.recipe_description">
                {{ errors.recipe_description.join('. ') }}
            </p>
            <p style="margin-top: 25px;">Время готовки рецета</p>
            <input type="text" v-model="cooktime" placeholder="Время готовки" /><br />
            <p class="red" v-if="errors.cooktime">
                {{ errors.cooktime.join('. ') }}
            </p>
            <p type="text">Выберите сложность</p><br />
            <select v-model="difficulty">
                <option value="Легко" type="radio">Легко</option>
                <option value="Средне" type="radio">Средне</option>
                <option value="Сложно" type="radio">Сложно</option>
            </select>
            <p class="red" v-if="errors.difficulty">
                {{ errors.difficulty.join('. ') }}
            </p>
            <p style="margin-top: 25px;">Выберите фото рецета</p>
            <input type="file" id="photo" style="border: none;" /><br /><br />
            <p class="red" v-if="errors.photo">
                {{ errors.photo.join('. ') }}
            </p>
            <button style="margin-bottom: 10px;" type="button" @click="recipeedit" class="button big fit">Редактировать
                рецепт</button>
            <img :src="PUBLIC + recipe.photo" alt="" />
        </article>


        <div v-if="toedit == 'ingredient'" style="display: flex; flex-direction: column; padding: 50px;"
            class="adminpanel greyborder">
            <article class="greyborder" style="padding: 20px; margin-bottom: 50px;">
                <h1>Добавление ингредиента</h1>
                <div>
                    <p type="text">Выберите ингредиент</p><br />
                    <select v-model="ingredient_category">
                        <option v-for="ingredient in ingredients" type="radio" :value="ingredient.id">{{ ingredient.name
                            }}
                            ({{ ingredient.unit }})</option>
                    </select>
                    <p class="red" v-if="errors.ingredient_category">
                        {{ errors.ingredient_category.join('. ') }}
                    </p>
                    <input type="text" v-model="quantity" placeholder="Количество" /><br />
                    <p class="red" v-if="errors.quantity">
                        {{ errors.quantity.join('. ') }}
                    </p>
                    <button style="margin-top: 10px;" type="button" @click="recipeingredientadd"
                        class="button big fit">Добавить
                        ингредиент</button>
                </div>
            </article>
            <article class="greyborder" style="padding: 20px;">
                <h1>Список ингредиентов:</h1>
                <table id="ingredients">
                    <tr>
                        <td>
                            <h4>Название</h4>
                        </td>
                        <td>
                            <h4>Количество</h4>
                        </td>
                        <td>Удаление</td>
                    </tr>
                    <tr v-for="ingredient in recipe_ingredients">
                        <td>{{ ingredient.ingredient.name }}</td>
                        <td>{{ ingredient.quantity }} ({{ ingredient.ingredient.unit }})</td>
                        <td class="delbutton" href="" @click="recipeingredientdelete(ingredient.id)">Удалить</td>
                    </tr>
                </table>
            </article>
        </div>

        <div v-if="toedit == 'step'" id="stepeditblock" class="adminpanel greyborder" style="padding: 50px;">
            <article class="greyborder" style="padding: 20px;">
                <h1>Добавление шагов</h1>
                <div id="addsteps">
                    <h4 style="margin-top: 10px;">Следующий шаг:</h4>
                    <p v-if="steps.length">{{ this.steps.length + 1 }}</p>
                    <p v-else>1</p>
                    <input type="text" v-model="step_description" placeholder="Описание шага" /><br />
                    <p class="red" v-if="errors.step_description">
                        {{ errors.step_description.join('. ') }}
                    </p>
                    <h4>Выберите фото</h4>
                    <input type="file" style="border: none;" id="step_photo" /><br /><br />
                    <p class="red" v-if="errors.step_photo">
                        {{ errors.step_photo.join('. ') }}
                    </p>
                    <button type="button" @click="stepadd">Добавить шаг</button>
                </div>
            </article>

            <article style="margin-top: 50px; padding: 20px;" class="greyborder">
                <h1>Редактирование шагов</h1>
                <div v-if="recipe.steps.length == 0">
                    <p>Ещё нет шагов</p>
                </div>
                <div v-if="recipe.steps.length != 0" v-for="step in steps" id="editsteps">
                    <h1 style="margin-top: 60px;">Шаг номер: {{ step.stepnumber }}</h1>
                    <h4>Описание:</h4>
                    <p>{{ step.description }}</p>
                    <input type="text" v-model="step_description_edit" placeholder="Новое описание шага" /><br />
                    <p class="red" v-if="errors.step_description_edit">
                        {{ errors.step_description_edit.join('. ') }}
                    </p>
                    <h4>Выберите новое фото</h4>
                    <input type="file" id="step_photo_edit" style="border: none;" /><br /><br />
                    <p class="red" v-if="errors.step_photo_edit">
                        {{ errors.step_photo_edit.join('. ') }}
                    </p>
                    <div style="display: flex; flex-direction: row; margin-bottom: 25px;">
                        <button style="margin-right: 25px;" @click="stepedit(step.id)">Редактирвать</button>
                        <button v-if="step.stepnumber == recipe.steps.length"
                            style="background-color: rgb(255, 0, 0); border: none;" @click="stepdelete(step.id)">Удалить
                            шаг</button>
                    </div>
                    <img :src="PUBLIC + step.image" alt="" />
                </div>
            </article>
        </div>
    </div>
    <div v-else>
        ЗАГРУЗКА...
    </div>
</template>
<script>
export default {
    name: 'EditPage',
    props: ['server', 'changePage', 'pageId', 'PUBLIC'],
    data() {
        return {
            recipe: null,
            categories: [],
            ingredients: [],
            recipe_ingredients: [],
            isLoad: false,

            recipe_name: null,
            category: null,
            recipe_description: null,
            cooktime: null,
            difficulty: null,
            photo: null,

            step_description_edit: null,

            steps: 0,

            toedit: 'recipe',

            errors: {},
        };
    },
    mounted() {
        this.recipeDetail();
        this.getCategories();
        this.getIngredients();
        this.getIngredientsRecipe();
    },
    methods: {
        toeditwhat(what) {
            if (what == 'recipe') {
                this.toedit = 'recipe'
            }
            if (what == 'ingredient') {
                this.toedit = 'ingredient'
            }
            if (what == 'step') {
                this.toedit = 'step'
            }
        },
        recipeDetail() {
            this.server('recipeDetail/' + this.pageId)
                .then((result) => {
                    this.recipe = result.recipe;
                    this.isLoad = true;
                    this.recipe_name = result.recipe.name;
                    this.category = result.recipe.category_id;
                    this.recipe_description = result.recipe.description;
                    this.cooktime = result.recipe.cooktime;
                    this.difficulty = result.recipe.difficulty;

                    this.steps = result.recipe.steps;
                })
                .catch((error) => console.log('error', error));
        },
        getCategories() {
            this.server('categoriesHome')
                .then((result) => {
                    this.categories = result;
                })
                .catch((error) => console.log('error', error));
        },
        getIngredients() {
            this.server('getIngredients')
                .then((result) => {
                    this.ingredients = result;
                })
                .catch((error) => console.log('error', error));
        },
        getIngredientsRecipe() {
            this.server('recipeIngredient/' + this.pageId)
                .then((result) => {
                    this.recipe_ingredients = result;
                })
                .catch((error) => console.log('error', error));
        },
        recipeedit() {
            let formdata = new FormData();
            formdata.append('recipe_name', this.recipe_name);
            formdata.append('category', this.category);
            formdata.append('recipe_description', this.recipe_description);
            formdata.append('cooktime', this.cooktime);
            formdata.append('difficulty', this.difficulty);
            let photo = document.querySelector('#photo');
            if (photo.files[0]) {
                formdata.append('photo', photo.files[0]);
            }
            this.server('recipeedit/' + this.pageId, 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }

                    if (result.message == 'ok') {
                        this.recipeDetail();
                        alert('Рецепт успешно обновлен!');
                    }
                })
                .catch((error) => console.log('error', error));
        },
        stepadd() {
            let formdata = new FormData();
            formdata.append('stepnumber', this.steps.length + 1);
            if (this.step_description) formdata.append('step_description', this.step_description);
            let step_photo = document.querySelector('#step_photo');
            if (step_photo.files[0]) {
                formdata.append('step_photo', step_photo.files[0]);
            }
            this.server('stepadd/' + this.pageId, 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }
                    if (result.message == 'ok') {
                        this.recipeDetail();
                        alert('Шаг добавлен');
                    }
                })
                .catch((error) => console.log('error', error));
        },
        stepdelete(id) {
            this.server('stepdelete/' + id)
                .then((result) => {
                    alert("Шаг удален!");
                    this.recipeDetail();
                })
                .catch((error) => console.log('error', error));
        },
        stepedit(id) {
            let formdata = new FormData();
            formdata.append('recipe_id', this.pageId);
            formdata.append('step_description_edit', this.step_description_edit);
            let step_photo_edit = document.querySelector('#step_photo_edit');
            if (step_photo_edit.files[0]) {
                formdata.append('step_photo_edit', step_photo_edit.files[0]);
            }
            this.server('stepedit/' + id, 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }

                    if (result.message == 'ok') {
                        this.recipeDetail();
                        alert('Шаг успешно обновлен!');
                    }
                })
                .catch((error) => console.log('error', error));
        },
        recipeingredientadd() {
            let formdata = new FormData();
            formdata.append('recipe_id', this.pageId);
            if (this.quantity) formdata.append('quantity', this.quantity);
            if (this.ingredient_category) formdata.append('ingredient_category', this.ingredient_category);
            this.server('recipeingredientadd', 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }
                    if (result.message == 'ok') {
                        alert('Ингредиент добавлен');
                        this.getIngredientsRecipe();
                    }
                })
                .catch((error) => console.log('error', error));
        },
        recipeingredientdelete(id) {
            this.server('recipeingredientdelete/' + id)
                .then((result) => {
                    console.log(result);
                    this.getIngredientsRecipe();
                })
                .catch((error) => console.log('error', error));
        },
    },
};
</script>
