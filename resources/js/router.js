import { createRouter, createWebHistory } from 'vue-router';
import { isLoggedIn } from './auth';
import { useMessages } from './composables/messages';
import Catalogus from './pages/Catalogus/Views/Catalogus.vue';
import Overview from './pages/Tool/Views/Overview.vue';
import Login from './pages/Login/Views/Login.vue';
import NotFound from './errors/NotFound.vue';
import Beheer from './pages/Beheer/Views/Beheer.vue';
import Add from './pages/Beheer/Views/Add.vue';
import Edit from './pages/Beheer/Views/Edit.vue';
import Overzicht from './pages/Beheer/Views/Overzicht.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: { name: 'catalogus' } },
        { path: '/catalogus', name: 'catalogus', component: Catalogus },
        { path: '/catalogus/:tool', name: 'overview', component: Overview },
        { path: '/login', name: 'login', component: Login, meta: { guest: true } },
        {
            path: '/beheer',
            name: 'beheer',
            component: Beheer,
            meta: { auth: true },
            children: [
                { path: 'add', name: 'add', component: Add },
                { path: 'edit', name: 'edit', component: Edit },
                { path: 'overzicht', name: 'overzicht', component: Overzicht
                 }
            ],
        },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFound },
    ],
});

// Routes met meta: { auth: true } zijn alleen voor ingelogde gebruikers.
// Wie niet is ingelogd, gaat naar de loginpagina; ?redirect= onthoudt waar die heen wilde.
// Routes met meta: { guest: true } (de loginpagina) zijn alleen voor wie nog niet is ingelogd;
// wie al is ingelogd, gaat door naar beheer.
router.beforeEach(async (to) => {
    const needsAuth = to.matched.some((record) => record.meta.auth);
    const guestOnly = to.matched.some((record) => record.meta.guest);

    if (!needsAuth && !guestOnly) {
        return;
    }

    const loggedIn = await isLoggedIn();

    if (needsAuth && !loggedIn) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (guestOnly && loggedIn) {
        return { name: 'beheer' };
    }
});

// Meldingen horen bij de pagina waar ze ontstonden; bij een nieuwe pagina verdwijnen ze.
const { clearAfterNavigation } = useMessages();
router.afterEach(clearAfterNavigation);

export default router;
