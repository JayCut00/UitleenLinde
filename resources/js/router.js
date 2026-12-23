import { createRouter, createWebHistory } from 'vue-router';
import Catalogus from './pages/Catalogus/Views/Catalogus.vue';
import Overview from './pages/Tool/Views/Overview.vue';
import NotFound from './errors/NotFound.vue';

export default createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: { name: 'catalogus' } },
        { path: '/catalogus', name: 'catalogus', component: Catalogus },
        { path: '/catalogus/:tool', name: 'overview', component: Overview },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFound },
    ],
});
