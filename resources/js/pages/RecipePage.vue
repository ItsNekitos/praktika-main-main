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
                    <RecipeDetailComponent :PUBLIC="PUBLIC" :recipe="recipe" :ingredients="ingredients" :changePage="changePage" :deleteRecipe="deleteRecipe" :user="user"/>
                    <StepByStepComponent :stepChange="stepChange" :PUBLIC="PUBLIC" :recipe="recipe" :step="step"/>
                </div>
            </div>
            <div class="sidediv"></div>
        </div>
    </div>
</template>
<script>
import RecipeDetailComponent from '@/components/RecipeDetailComponent.vue';
import StepByStepComponent from '@/components/StepByStepComponent.vue';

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
    components: {
        StepByStepComponent,
        RecipeDetailComponent,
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
