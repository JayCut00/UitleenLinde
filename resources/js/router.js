import { createRouter, createWebHistory } from 'vue-router';
import Catalogus from './pages/Catalogus/Views/catalogus.vue';
import NotFound from './errors/NotFound.vue';

export default createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: { name: 'catalogus' } },
        { path: '/catalogus', name: 'catalogus', component: Catalogus },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFound },
    ],
});
