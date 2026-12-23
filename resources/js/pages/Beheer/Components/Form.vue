<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { saveTool } from '../../../composables/submit';
import { useMessages } from '../../../composables/messages';

const { showError, clear } = useMessages();

const props = defineProps({
    tool: { type: Object, default: null },
});

const emit = defineEmits(['saved']);

const statuses = [
    { value: 'in_orde', label: 'Beschikbaar' },
    { value: 'kapot', label: 'Kapot' },
    { value: 'in_reparatie', label: 'In reparatie' },
];

const toolForm = ref({
    category_id: props.tool?.category_id ?? '',
    name: props.tool?.name ?? '',
    description: props.tool?.description ?? '',
    loan_period: props.tool?.loan_period_days ?? '',
    safety_warning: props.tool?.safety_warning ?? '',
    status: props.tool?.status ?? 'in_orde',
});

const hasWarning = ref(Boolean(props.tool?.safety_warning));

watch(hasWarning, (value) => {
    if (!value) {
        toolForm.value.safety_warning = '';
    }
});

const categories = ref([]);

onMounted(async () => {
    const response = await fetch('/api/categories', { headers: { Accept: 'application/json' } });
    categories.value = response.ok ? await response.json() : [];
});

const fileInput = ref(null);
const file = ref(null);
const previewUrl = ref(null);

function clearPreview() {
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value);
    }
}

function onFileChange(event) {
    const selected = event.target.files[0];
    if (!selected || !selected.type.startsWith('image/')) return;

    clearPreview();
    file.value = selected;
    previewUrl.value = URL.createObjectURL(selected);
}

onBeforeUnmount(clearPreview);

function photoSrc() {
    if (previewUrl.value) return previewUrl.value;
    if (props.tool?.photo_path) return `/${props.tool.photo_path}`;
    return '/geen-foto.svg';
}

async function handleSubmit() {
    clear();

    const data = new FormData();
    data.append('category_id', toolForm.value.category_id);
    data.append('name', toolForm.value.name);
    data.append('description', toolForm.value.description);
    data.append('loan_period_days', toolForm.value.loan_period);
    data.append('status', toolForm.value.status);
    data.append('safety_warning', hasWarning.value ? toolForm.value.safety_warning : '');
    if (file.value) data.append('photo', file.value);

    const result = await saveTool(data, props.tool?.id ?? null);

    if (result.errors) {
        showError(result.errors);
        return;
    }

    emit('saved', result.tool);
}
</script>

<template>
    <form class="tool-form" @submit.prevent="handleSubmit">
        <div class="fields">
            <label for="category">Categorie</label>
            <select id="category" v-model="toolForm.category_id" class="input" required>
                <option value="" disabled>Kies een categorie</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
            </select>

            <label for="name">Naam gereedschap</label>
            <!-- Dezelfde grenzen als de constanten in App\Models\Tool. -->
            <input id="name" v-model="toolForm.name" class="input" type="text" maxlength="255" required />

            <label for="description">Beschrijving</label>
            <input id="description" v-model="toolForm.description" class="input" type="text" maxlength="255" required />

            <label for="loan_period">Leenperiode (dagen)</label>
            <input id="loan_period" v-model="toolForm.loan_period" type="number" min="1" max="365" class="input" required />

            <fieldset class="radio-group">
                <legend>Veiligheidswaarschuwing</legend>
                <label><input v-model="hasWarning" type="radio" name="has_warning" :value="true" /> Ja</label>
                <label><input v-model="hasWarning" type="radio" name="has_warning" :value="false" /> Nee</label>
            </fieldset>
            <input
                v-if="hasWarning"
                v-model="toolForm.safety_warning"
                class="input"
                type="text"
                maxlength="1000"
                aria-label="Veiligheidswaarschuwing"
                required
            />

            <label for="status">Status</label>
            <select id="status" v-model="toolForm.status" class="input">
                <option v-for="status in statuses" :key="status.value" :value="status.value">
                    {{ status.label }}
                </option>
            </select>
        </div>

        <div class="photo-upload">
            <img :src="photoSrc()" :alt="previewUrl ? 'Voorbeeld van de gekozen foto' : 'Huidige foto'" class="preview" />

            <input ref="fileInput" type="file" accept="image/*" hidden @change="onFileChange" />
            <button type="button" class="input" @click="fileInput.click()">
                {{ file || tool?.photo_path ? 'Andere foto kiezen' : 'Foto uploaden' }}
            </button>
            <button type="submit" class="input">Opslaan</button>
        </div>
    </form>
</template>

<style scoped>
label {
    padding-bottom: 5px;
}

button {
    padding: 5px;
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
