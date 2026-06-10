<template>
    <!-- Main -->
    <div id="mainadmin">
        <!-- Post -->
        <article class="adminpanel greyborder">
            <h1>Добавить рецепт</h1>
            <p style="margin-top: 25px;" type="text">Название рецепта</p>
            <input type="text" v-model="recipe_name" placeholder="Название" /><br />
            <p class="red" v-if="errors.recipe_name">
                {{ errors.recipe_name.join('. ') }}
            </p>



            <p type="text">Выберите категорию</p><br />
            <select v-model="category">
                <option v-for="cat in categories" type="radio" :value="cat.id">{{ cat.name }}</option>
            </select>
            <p class="red" v-if="errors.category">
                {{ errors.category.join('. ') }}
            </p>


            <p style="margin-top: 25px;" type="text">Описание рецепта</p>
            <input type="text" v-model="recipe_description" placeholder="Описание" /><br />
            <p class="red" v-if="errors.recipe_description">
                {{ errors.recipe_description.join('. ') }}
            </p>

            <p style="margin-top: 25px;" type="text">Время готовки рецепта</p>
            <input type="text" v-model="cooktime" placeholder="Время готовки (в минутах)" /><br />
            <p class="red" v-if="errors.cooktime">
                {{ errors.cooktime.join('. ') }}
            </p>


            <p style="margin-top: 25px;" type="text">Выберите сложность</p><br />
            <select v-model="difficulty">
                <option value="Легко" type="radio">Легко</option>
                <option value="Средне" type="radio">Средне</option>
                <option value="Сложно" type="radio">Сложно</option>
            </select>
            <p class="red" v-if="errors.difficulty">
                {{ errors.difficulty.join('. ') }}
            </p>



            <p style="margin-top: 25px;">Выберите фото рецепта</p>
            <input type="file" id="photo" style="border: none;"/><br /><br />
            <p class="red" v-if="errors.photo">
                {{ errors.photo.join('. ') }}
            </p>
            <button type="button" @click="recipeadd" class="button big fit">Добавить рецепт</button>
        </article>



        <article class="adminpanel greyborder">
            <h1>Добавить категорию</h1>
            <p style="margin-top: 25px;">Название категории</p>
            <input type="text" v-model="category_name" placeholder="Название" /><br />
            <p class="red" v-if="errors.category_name">
                {{ errors.category_name.join('. ') }}
            </p>

            <p style="margin-top: 25px;">Описание категории</p>
            <input type="text" v-model="description" placeholder="Описание" /><br />
            <p class="red" v-if="errors.description">
                {{ errors.description.join('. ') }}
            </p>
            <button type="button" @click="categoryadd" class="button big fit">Добавить</button>
        </article>

        
        <article class="adminpanel greyborder">
            <h1>Добавить ингредиент</h1>

            <p style="margin-top: 25px;">Название ингредиента</p>
            <input type="text" v-model="ingredient_name" placeholder="Название" /><br />
            <p class="red" v-if="errors.ingredient_name">
                {{ errors.ingredient_name.join('. ') }}
            </p>
            <p style="margin-top: 25px;">Единица измерения категории</p>
            <input type="text" v-model="unit" placeholder="Единица измерения" /><br />
            <p class="red" v-if="errors.unit">
                {{ errors.unit.join('. ') }}
            </p>
            <button type="button" @click="ingredientadd" class="button big fit">Добавить</button>
        </article>
    </div>
</template>
<script>
export default {
    name: 'AdminPage',
    props: ['server', 'changePage', 'pageId', 'PUBLIC'],
    data() {
        return {
            name: null,
            subtitle: null,
            anons: null,
            contentt: null,
            photo: null,
            categories: [],
            errors: {},
        };
    },
    mounted() {
        this.getCategories();
    },
    methods: {
        getCategories() {
            this.server('categoriesHome')
                .then((result) => {
                    this.categories = result;
                })
                .catch((error) => console.log('error', error));
        },
        recipeadd() {
            let formdata = new FormData();
            if (this.recipe_name) formdata.append('recipe_name', this.recipe_name);
            if (this.category) formdata.append('category', this.category);
            if (this.recipe_description) formdata.append('recipe_description', this.recipe_description);
            if (this.cooktime) formdata.append('cooktime', this.cooktime);
            if (this.difficulty) formdata.append('difficulty', this.difficulty);
            let photo = document.querySelector('#photo');
            if (photo.files[0]) {
                formdata.append('photo', photo.files[0]);
            }
            this.server('recipeadd', 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }

                    if (result.message == 'ok') {
                        alert('Рецепт добавлен');
                        this.changePage('EditPage', result.id);
                    }
                })
                .catch((error) => console.log('error', error));
        },
        categoryadd() {
            let formdata = new FormData();
            if (this.category_name) formdata.append('category_name', this.category_name);
            if (this.description) formdata.append('description', this.description);
            this.server('categoryadd', 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }
                    if (result.message == 'ok') {
                        alert('Категория добавлена');
                    }
                })
                .catch((error) => console.log('error', error));
        },
        ingredientadd() {
            let formdata = new FormData();
            if (this.ingredient_name) formdata.append('ingredient_name', this.ingredient_name);
            if (this.unit) formdata.append('unit', this.unit);
            this.server('ingredientadd', 'POST', formdata)
                .then((result) => {
                    if (result.errors) {
                        this.errors = result.errors;
                    }
                    if (result.message == 'ok') {
                        alert('Ингредиент добавлен');
                    }
                })
                .catch((error) => console.log('error', error));
        },
    },
};
</script>
