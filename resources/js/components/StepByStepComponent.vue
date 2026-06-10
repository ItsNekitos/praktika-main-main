<template>
    <div id="stepdiv">
        <div v-if="recipe.steps.length == 0">
            <p>Администратор ещё не прописал шаги для рецепта</p>
        </div>
        <div v-if="recipe.steps.length != 0" id="steps">
            <h2 style="margin: 10px">Пошаговое приготовление</h2>
            <div>
                <h4>Шаг:</h4>
                <p>{{ recipe.steps[step].stepnumber }} из {{ recipe.steps.length }}</p>
                <h4>Описание шага:</h4>
                <p>{{ recipe.steps[step].description }}</p>
                <div style="display: flex; align-items: center; justify-content: center">
                    <img style="margin: 10px; border-radius: 5px" :src="PUBLIC + recipe.steps[step].image" alt="" />
                </div>
            </div>
            <div class="pagination">
                <a v-if="recipe.steps[step].stepnumber != '1'" @click.prevent="stepChange('backward')">Назад</a>
                <a v-if="recipe.steps[step].stepnumber <= recipe.steps.length - 1" @click.prevent="stepChange('forward')">Дальше</a>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'StepByStepComponent',
    props: ['recipe', 'PUBLIC', 'step', 'stepChange',],
};
</script>
