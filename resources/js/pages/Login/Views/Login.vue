<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { login } from '../../../auth';
import { useMessages } from '../../../composables/messages';

const route = useRoute();
const router = useRouter();

const form = ref({
    email: '',
    password: '',
});
const { showError, showSuccess, clear } = useMessages();

const handleSubmit = async () => {
    clear();

    const error = await login(form.value.email, form.value.password);

    if (error) {
        showError(error);
        form.value.password = '';
        return;
    }

    // persist: de melding blijft staan op de pagina waar we nu heen gaan.
    showSuccess('Je bent ingelogd.', { persist: true });

    const redirect = route.query.redirect;
    const target = typeof redirect === 'string' && redirect.startsWith('/') && !redirect.startsWith('//')
        ? redirect
        : { name: 'beheer' };

    router.push(target);
};
</script>
<template>
    <div class="login">
        <form class="card login__panel" @submit.prevent="handleSubmit">
            <p class="title">Inloggen:</p>
            <label for="email">E-mailadres</label>
            <input
                id="email"
                v-model="form.email"
                type="email"
                class="input"
                autocomplete="username"
                placeholder="voor@beeld.nl"
                required
            />
            <label for="password">Wachtwoord</label>
            <input
                id="password"
                v-model="form.password"
                type="password"
                class="input"
                autocomplete="current-password"
                placeholder="••••••"
                required
            />
            <button class="input" type="submit">Log in</button>
        </form>
    </div>
</template>
<style scoped>
button:hover {
    background-color: #466c43;
    color: white;
    transition: background-color 0.2s ease, transform 0.2s ease;
}
button:active {
    background-color: #2b4229;
}

.input {
    border: 1px solid rgba(0, 0, 0, 0.144);
    border-radius: 10px;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
    padding: 0 5px 0 5px;

}

/* Vult het scherm onder de navbar (77px, op mobiel 67px) en zet het paneel in het midden. */
.login {
    min-height: calc(100dvh - 77px);
    display: grid;
    place-items: center;
    padding: 1rem;
}

.login__panel {
    width: min(100%, 400px);
}

.title {
    font-weight: bold;
}

@media (max-width: 480px) {
    .login {
        min-height: calc(100dvh - 67px);
    }
}
</style>
