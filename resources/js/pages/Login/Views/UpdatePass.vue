<script setup>
import { ref } from 'vue';
import { resetPass } from '../../../auth';
import { useMessages } from '../../../composables/messages';

const { showError, showSuccess, clear } = useMessages();

const emptyForm = () => ({
    current_password: '',
    password: '',
    password_confirmation: '',
})
const form = ref(emptyForm());
const loading = ref(false);

async function submit() {
    clear();
    loading.value = true;
    const error = await resetPass(form.value);
    loading.value = false;

    if (error) {
        showError(error);
        return
    }
    form.value = emptyForm();
    showSuccess('Het wachtwoord is succesvol gewijzigd');
}

</script>

<template>
<form @submit.prevent="submit">
    <div class="passcontainer">
        <p class="title">Verander je wachtwoord</p>
        <label class="passlabel">Huidig wachtwoord</label>
        <input v-model="form.current_password" type="password" placeholder="••••••••••" />
        <label class="passlabel">Nieuwe wachtwoord</label>
        <input v-model="form.password" type="password" placeholder="••••••••••" />
        <label class="passlabel">Herhaal wachtwoord</label>
        <input v-model="form.password_confirmation" type="password" placeholder="••••••••••" />
    </div>

    <button type="submit" class="submitbtn">opslaan</button>
</form>

</template>

<style scoped>
.title {
    font-size: 22px;
    font-weight: bold;
    padding-bottom: 5px;
}
.passcontainer {
    display: flex;
    flex-direction: column;
}

input {
    border: 1px solid rgba(0, 0, 0, 0.068);
    border-radius: 10px;
    box-shadow: 0 5px 16px rgb(34 55 38 / 5%);
    padding: 0 5px 0 5px;
    margin: 5px;
}
button {
    border: 2px solid rgba(0, 0, 0, 0.103);
    border-radius: 10px;
    padding: 5px;
    font-size: 16px;
}

button:hover {
    background-color: #466c43;
    color: white;
    transition: background-color 0.2s ease, transform 0.2s ease;
}
button:active {
    background-color: #2b4229;
}
</style>
