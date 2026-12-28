<script setup>
import { ref } from 'vue';
import { handleDelete } from '../../../composables/submit';
import { useMessages } from '../../../composables/messages';
import { statuses, useToolForm } from '../../../composables/store';

const { showError, clear } = useMessages();

const props = defineProps({
    tool: { type: Object, default: null },
});

const emit = defineEmits(['saved', 'deleted']);

const { categories, form, hasWarning, file, previewUrl, photoSrc, choosePhoto, save } = useToolForm(props.tool);

const fileInput = ref(null);

async function handleSubmit() {
    clear();

    const result = await save();

    if (result.errors) {
        showError(result.errors);
        return;
    }

    emit('saved', result.tool);
}

async function onDelete() {
    const deleted = await handleDelete(props.tool);

    if (deleted === false) {
        showError('Het gereedschap kon niet worden verwijderd. Probeer het later opnieuw.');
    } else if (deleted) {
        emit('deleted', props.tool);
    }
}
</script>

<template>
    <form class="tool-form" @submit.prevent="handleSubmit">
        <div class="fields">
            <label for="category">Categorie</label>
            <select id="category" v-model="form.category_id" class="input" required>
                <option value="" disabled>Kies een categorie</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
            </select>

            <label for="name">Naam gereedschap</label>
            <input id="name" v-model="form.name" class="input" type="text" maxlength="255" required />

            <label for="description">Beschrijving</label>
            <input id="description" v-model="form.description" class="input" type="text" maxlength="255" required />

            <label for="loan_period">Leenperiode (dagen)</label>
            <input id="loan_period" v-model="form.loan_period_days" type="number" min="1" max="30" class="input" required />

            <fieldset class="radio-group">
                <legend>Veiligheidswaarschuwing</legend>
                <label><input v-model="hasWarning" type="radio" name="has_warning" :value="true" /> Ja</label>
                <label><input v-model="hasWarning" type="radio" name="has_warning" :value="false" /> Nee</label>
            </fieldset>
            <input
                v-if="hasWarning"
                v-model="form.safety_warning"
                class="input"
                type="text"
                maxlength="1000"
                aria-label="Veiligheidswaarschuwing"
                required
            />

            <label for="status">Status</label>
            <select id="status" v-model="form.status" class="input">
                <option v-for="status in statuses" :key="status.value" :value="status.value">
                    {{ status.label }}
                </option>
            </select>
        </div>

        <div class="photo-upload">
            <img :src="photoSrc" :alt="previewUrl ? 'Voorbeeld van de gekozen foto' : 'Huidige foto'" class="preview" />

            <input ref="fileInput" type="file" accept="image/*" hidden @change="choosePhoto" />
            <button type="button" class="input" @click="fileInput.click()">
                {{ file || tool?.photo_path ? 'Andere foto kiezen' : 'Foto uploaden' }}
            </button>
            <button type="submit" class="button">Opslaan</button>
            <button v-if="tool" type="button" class="button delete" @click="onDelete">Verwijder gereedschap</button>
        </div>
    </form>
</template>

<style scoped>
label {
    padding-bottom: 5px;
}

button {
    padding: 5px;
    border: 1px solid rgba(0, 0, 0, 0.068);
    border-radius: 10px;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
    padding-bottom: 5px;
    padding-left: 5px;
}
button.delete:hover {
    background-color: rgb(172, 0, 0);
    color: white;
    transition: background-color 0.2s ease, transform 0.2s ease;
}
button.delete:active {
    background-color:rgb(128, 0, 0)
}

button:hover {
    background-color: #466c43;
    color: white;
    transition: background-color 0.2s ease, transform 0.2s ease;
}

button:active {
    background-color: #2b4229;
}

.input {
    border: 1px solid rgba(0, 0, 0, 0.068);
    border-radius: 10px;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
    padding-bottom: 5px;
    padding-left: 5px;
}



.radio-group {
    display: flex;
    gap: 1rem;
}

.radio-group legend {
    margin-bottom: 0.25rem;
}

.tool-form {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 260px;
    align-items: start;
    gap: 15rem;
}

.fields {
    display: flex;
    flex-direction: column;
}

.photo-upload {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.preview {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: contain;
    border-radius: 10px;
    background: #edf4e9;
}

@media (max-width: 700px) {
    .tool-form {
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
    }
}
</style>
