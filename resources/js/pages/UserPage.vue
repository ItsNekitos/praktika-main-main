<template>
    <UserProfileComponent :changePage="changePage" :PUBLIC="PUBLIC" :favoritesUser="favoritesUser" :favoriteDelete="favoriteDelete" :favorites="favorites"/>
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
