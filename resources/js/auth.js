import axios from 'axios';
import { computed, ref } from 'vue';

const Roles = Object.freeze({
    Volunteer: 'vrijwilliger',
});

const user = ref(null);

export const loggedIn = computed(() => user.value !== null);
export const isVolunteer = computed(() => user.value?.role === Roles.Volunteer);

export async function login(email, password) {
    try {
        await axios.get('/sanctum/csrf-cookie');
        const { data } = await axios.post('/api/login', { email, password });

        user.value = data;
        return null;
    } catch (e) {
        if (e.response?.status === 422) {
            return Object.values(e.response.data.errors ?? {}).flat()[0] ?? e.response.data.message;
        }
        if (e.response?.status === 429) {
            return 'Te veel pogingen. Wacht een minuut en probeer het opnieuw.';
        }
        console.error(e);
        return 'Inloggen is niet gelukt. Probeer het later opnieuw.';
    }
}

export async function logout() {
    try {
        await axios.post('/api/logout');
    } catch (e) {
        // Bij een 401 was de sessie al verlopen, dus is de gebruiker al uitgelogd.
        if (e.response?.status !== 401) {
            console.error(e);
            return false;
        }
    }

    user.value = null;
    return true;
}

export async function isLoggedIn() {
    try {
        const { data } = await axios.get('/api/user');
        user.value = data;
    } catch {
        user.value = null;
    }

    return loggedIn.value;
}

//Password reset
export async function resetPass(form) {
    try {
        await axios.put('/api/wachtwoord', form);
        return null;
    } catch (e) {
        if (e.response?.status === 422) {
            return Object.values(e.response.data.errors ?? {}).flat()[0] ?? e.response.data.message;
        }
        if (e.response?.status === 429) {
            return 'Te veel pogingen, probeer het later nog eens.';
        }
        // 401: niet meer ingelogd. 419: de sessie, en daarmee het CSRF-token, is verlopen.
        if ([401, 419].includes(e.response?.status)) {
            user.value = null;
            return 'Je sessie is verlopen. Log opnieuw in om je wachtwoord te wijzigen.';
        }
        console.error(e);
        return 'Er is iets misgegaan.';
    }
}
