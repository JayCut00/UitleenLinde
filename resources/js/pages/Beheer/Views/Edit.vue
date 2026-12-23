<script setup>
import { onMounted, ref } from 'vue';
import ToolForm from '../Components/Form.vue';
import { useMessages } from '../../../composables/messages';

const { showError, showSuccess, clear } = useMessages();

const tools = ref([]);
// De foutmelding zelf staat in de banner; dit houdt alleen de lege lijst verborgen.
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
    // De lijst bijwerken, zodat een nieuwe naam meteen zichtbaar is.
    tools.value = tools.value.map((item) => (item.id === tool.id ? tool : item));
    selected.value = tool;
    showSuccess('De wijzigingen zijn opgeslagen.');
}
</script>
<template>
    <div>
        <template v-if="selected">
            <button type="button" class="back" @click="selected = null">↩ Terug naar de lijst</button>
            <p class="title">{{ selected.sticker_number }} – {{ selected.name }} bewerken</p>
            <!-- Per apparaat een eigen key, zodat het formulier opnieuw wordt ingevuld bij een ander apparaat. -->
            <ToolForm :key="selected.id" :tool="selected" @saved="onSaved" />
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
}
</style>
