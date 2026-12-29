import { createRouter, createWebHistory } from 'vue-router';
import { isLoggedIn, isVolunteer } from './auth';
import { useMessages } from './composables/messages';
import Catalogus from './pages/Catalogus/Views/Catalogus.vue';
import Overview from './pages/Tool/Views/Overview.vue';
import Login from './pages/Login/Views/Login.vue';
import NotFound from './errors/NotFound.vue';
import Beheer from './pages/Beheer/Views/Beheer.vue';
import Add from './pages/Beheer/Views/Add.vue';
import Edit from './pages/Beheer/Views/Edit.vue';
import Overzicht from './pages/Beheer/Views/Overzicht.vue';
import UpdatePass from './pages/Login/Views/UpdatePass.vue';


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
            meta: { auth: true, volunteer: true },
            children: [
                { path: 'add', name: 'beheer.add', component: Add },
                { path: 'edit/:tool', name: 'beheer.edit', component: Edit },
                { path: 'overzicht', name: 'beheer.overzicht', component: Overzicht },
                // Ook leden mogen hun wachtwoord wijzigen.
                { path: '/wachtwoord', name: 'beheer.wachtwoord', component: UpdatePass, meta: { volunteer: false } },
            ],
        },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFound },
    ],
});




const { clearAfterNavigation, showError } = useMessages();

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

    // to.meta voegt de meta van ouder en kind samen; het kind wint.
    if (to.meta.volunteer && !isVolunteer.value) {
        showError('Alleen vrijwilligers hebben toegang tot het beheer.', { persist: true });
        return { name: 'catalogus' };
    }

    if (guestOnly && loggedIn) {
        return { name: isVolunteer.value ? 'beheer.overzicht' : 'catalogus' };
    }
});

router.afterEach(clearAfterNavigation);

export default router;
