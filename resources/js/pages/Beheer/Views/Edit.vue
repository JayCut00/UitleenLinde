<script setup>
import { onMounted, ref } from 'vue';
import ToolForm from '../Components/Form.vue';
import { useMessages } from '../../../composables/messages';
import { restoreTool } from '../../../composables/submit';

const { showError, showSuccess, clear } = useMessages();

const tools = ref([]);
const error = ref(false);
const selected = ref(null);

onMounted(async () => {
    try {
        const response = await fetch('/api/tools', { headers: { Accept: 'application/json' } });

        if (!response.ok) {
            throw new Error(`Gereedschap ophalen mislukt (status ${response.status})`);
        }

        tools.value = await response.json();
    } catch (e) {
        console.error(e);
        error.value = true;
        showError('De materialen konden niet worden geladen.');
    }
});

function select(tool) {
    selected.value = tool;
    clear();
}

function onSaved(tool) {
    tools.value = tools.value.map((item) => (item.id === tool.id ? tool : item));
    selected.value = tool;
    showSuccess('De wijzigingen zijn opgeslagen.');
}

function onDeleted(tool) {
    tools.value = tools.value.filter((item) => item.id !== tool.id);
    selected.value = null;
    showSuccess(`${tool.name} (${tool.sticker_number}) is verwijderd.`, {
        action: { text: 'Terugzetten', handler: () => undoDelete(tool) },
    });
}

async function undoDelete(tool) {
    const restored = await restoreTool(tool.id);

    if (!restored) {
        showError(`${tool.name} kon niet worden teruggezet. Probeer het later opnieuw.`);
        return;
    }

    tools.value = [...tools.value, restored].sort((a, b) => a.name.localeCompare(b.name));
    showSuccess(`${restored.name} (${restored.sticker_number}) is teruggezet.`);
}
</script>
<template>
    <button type="button" class="back" @click="selected = null">↩ Terug naar de lijst</button>
    <div>
        <template v-if="selected">
            <p class="title">{{ selected.sticker_number }} – {{ selected.name }} bewerken</p>
            <ToolForm :key="selected.id" :tool="selected" @saved="onSaved" @deleted="onDeleted" />
        </template>

        <template v-else>
            <p>Selecteer een apparaat uit de lijst:</p>
            <ul v-if="!error" class="tool-list">
                <li v-for="tool in tools" :key="tool.id">
                    <button type="button" class="tool-link" @click="select(tool)">
                        {{ tool.sticker_number }} – {{ tool.name }}
                    </button>
                </li>
            </ul>
        </template>
    </div>
</template>
<style scoped>
.tool-list {
    list-style: disc;
    padding-left: 1.5rem;
}

.tool-link,
.back {
    color: #466c43;
    cursor: pointer;
    text-align: left;
}

.tool-link:hover,
.back:hover {
    text-decoration: underline;
}

.back {
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.title {
    color: #466c43;
    font-weight: bold;
    padding-bottom: 10px;
}
</style>
