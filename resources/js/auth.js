import axios from 'axios';
import { ref } from 'vue';

export const loggedIn = ref(false);

export async function login(email, password) {
    try {
        await fetch('/sanctum/csrf-cookie', { credentials: 'same-origin' });

        const response = await fetch('/api/login', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-XSRF-TOKEN': readCookie('XSRF-TOKEN'),
            },
            body: JSON.stringify({ email, password }),
        });

        if (response.ok) {
            loggedIn.value = true;
            return null;
        }

        if (response.status === 422) {
            const data = await response.json();
            return Object.values(data.errors ?? {}).flat()[0] ?? data.message;
        }

        if (response.status === 429) {
            return 'Te veel pogingen. Wacht een minuut en probeer het opnieuw.';
        }

        throw new Error(`Inloggen mislukt (status ${response.status})`);
    } catch (e) {
        console.error(e);
        return 'Inloggen is niet gelukt. Probeer het later opnieuw.';
    }
}

export async function logout() {
    try {
        const response = await fetch('/api/logout', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': readCookie('XSRF-TOKEN'),
            },
        });

        if (!response.ok && response.status !== 401) {
            throw new Error(`Uitloggen mislukt (status ${response.status})`);
        }

        loggedIn.value = false;
        return true;
    } catch (e) {
        console.error(e);
        return false;
    }
}

export function readCookie(name) {
    const match = document.cookie.match(new RegExp(`(?:^|; )${name}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : '';
}

export async function isLoggedIn() {
    try {
        const response = await fetch('/api/user', {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });

        loggedIn.value = response.ok;
    } catch {
        loggedIn.value = false;
    }

    return loggedIn.value;
}

//Password reset
export async function resetPass(form) {
    try {
        await axios.put('/api/updatepass', form);
        return null;
    } catch (e) {
        if (e.response?.status === 422) {
            return Object.values(e.response.data.errors ?? {}).flat()[0] ?? e.response.data.message;
        }
        if (e.response?.status === 429) {
            return 'Te veel pogingen, probeer het later nog eens.';
        }
        console.error(e);
        return 'Er is iets misgegaan.';
    }
}
