<template>
    <!-- Main -->
    <div id="main">
        <div class="sidediv"></div>
        <div id="mainblock">
            <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 50px">
                <h1>Рецепты</h1>
            </div>

            <div id="serachbar">
                <input type="text" class="greyborder" v-model="search" placeholder="Поиск рецепта" />
                <button @click="filterOn" type="button">Найти</button>
            </div>

            <div id="recipfilt">
                <section id="sidebar" class="greyborder">
                    <!-- Intro -->
                    <section id="intro">
                        <div>
                            <header>
                                <h2>Сортировка</h2>
                            </header>
                            <select v-model="selectSort" @change="changeSort" class="greyborder">
                                <option v-for="(sort, key) in sortOptions" :value="key">{{ sort.text }}</option>
                            </select>
                        </div>
                        <div>
                            <header>
                                <h2>Фильтрация</h2>
                            </header>
                            <div>
                                <h4>Категория</h4>
                                <div class="pickcheck">
                                    <div v-for="category in categories" class="check">
                                        <input v-model="checkedCategories" :value="category.id" type="checkbox"
                                            :id="category.id" />
                                        <label :for="category.id"> {{ category.name }} </label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h4>Время</h4>
                                <div class="pickcheck">
                                    <div class="check">
                                        <input v-model="checkedTime" value="[0, 30]" type="radio" name="btnradios"
                                            id="btnradio1" />
                                        <label for="btnradio1">до 30 мин</label>
                                    </div>
                                    <div class="check">
                                        <input v-model="checkedTime" value="[30, 60]" type="radio" name="btnradios"
                                            id="btnradio2" />
                                        <label for="btnradio2">30-60 мин</label>
                                    </div>
                                    <div class="check">
                                        <input v-model="checkedTime" value="[60, 6100]" type="radio" name="btnradios"
                                            id="btnradio3" />
                                        <label for="btnradio3">более 60 мин</label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h4>Сложность</h4>
                                <div class="pickcheck">
                                    <div class="check">
                                        <input v-model="checkedDif" value="Легко" type="radio" name="btnradio"
                                            id="btnradio4" />
                                        <label for="btnradio4">Легко</label>
                                    </div>
                                    <div class="check">
                                        <input v-model="checkedDif" value="Средне" type="radio" name="btnradio"
                                            id="btnradio5" />
                                        <label for="btnradio5">Средне</label>
                                    </div>
                                    <div class="check">
                                        <input v-model="checkedDif" value="Сложно" type="radio" name="btnradio"
                                            id="btnradio6" />
                                        <label for="btnradio6">Сложно</label>
                                    </div>
                                </div>
                            </div>
                            <div id="buttondiv">
                                <button @click="filterOn">Применить</button>
                            </div>
                        </div>
                    </section>
                </section>
                <div id="recipeslist">
                    <div id="recipescards">
                        <template v-for="recipe in recipes.data">
                            <RecipeListComponent :recipe="recipe" :changePage="changePage" :PUBLIC="PUBLIC"
                                :server="server" :isUser="isUser" />
                        </template>
                    </div>
                    <!-- Pagination -->
                    <div id="pagination" class="greyborder" style="display: flex; align-items: center; justify-content: center;">
                        <a v-if="page > 1" href="#" @click.prevent="recipesHome(page - 1)"><<< Предыдущая страница</a>
                        <a v-if="page < last_page" href="#" @click.prevent="recipesHome(page + 1)">Следущая страница >>></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidediv"></div>
    </div>
</template>
<script>
import RecipeListComponent from '@/components/RecipeListComponent.vue';

export default {
    name: 'HomePage',
    props: ['server', 'changePage', 'PUBLIC', 'user', 'isUser'],
    components: {
        RecipeListComponent,
    },
    data() {
        return {
            recipes: {
                data: [],
            },
            categories: [],
            checkedCategories: [],
            checkedTime: '',
            checkedDif: '',
            serch: '',
            sort: {
                field: 'created_at',
                by: 'desc',
            },
            sortOptions: [
                { text: 'От новых к старым', field: 'created_at', by: 'desc' },
                { text: 'От старых к новым', field: 'created_at', by: 'asc' },
                { text: 'Время готовки по возрастанию', field: 'cooktime', by: 'asc' },
                { text: 'Время готовки по убыванию', field: 'cooktime', by: 'desc' },
            ],
            isfilter: false,
            selectSort: 0,
            page: 1,
            last_page: 1,
        };
    },
    mounted() {
        this.recipesHome();
        this.getCategories();
    },
    methods: {
        recipesHome(page = 1) {
            let formdata = new FormData();
            formdata.append('sort', JSON.stringify(this.sort));
            if (this.isfilter) {
                if (this.checkedCategories.length > 0) {
                    formdata.append('categories', JSON.stringify(this.checkedCategories));
                }
                if (this.checkedDif) {
                    formdata.append('difficulty', this.checkedDif);
                }
                if (this.checkedTime) {
                    formdata.append('checkedTime', this.checkedTime);
                }
                if (this.search) {
                    formdata.append('search', this.search);
                }
            }
            this.server('recipesHome?page=' + page, 'POST', formdata)
                .then((result) => {
                    this.recipes = result.recipes;
                    this.page = result.recipes.current_page;
                    this.last_page = result.recipes.last_page;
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
        changeSort(event) {
            this.sort.field = this.sortOptions[event.target.value].field;
            this.sort.by = this.sortOptions[event.target.value].by;
            this.recipesHome();
        },
        filterOn() {
            this.isfilter = true;
            this.recipesHome();
        },
    },
};
</script>
