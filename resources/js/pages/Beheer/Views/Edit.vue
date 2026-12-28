<script setup>
import { computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import ToolForm from '../Components/Form.vue';
import { useMessages } from '../../../composables/messages';
import { restoreTool } from '../../../composables/submit';
import { useStore } from '../../../composables/store';

const { showError, showSuccess } = useMessages();
const { tools, loading, error, fetchTools } = useStore();

const route = useRoute();
const router = useRouter();

// Het apparaat in de URL (/beheer/edit/:tool) is het apparaat dat wordt bewerkt.
const selectedId = computed(() => route.params.tool);
const selected = computed(() => tools.value.find((tool) => String(tool.id) === String(selectedId.value)) ?? null);

onMounted(fetchTools);

function backToList() {
    return router.push({ name: 'beheer.edit' });
}

function onSaved(tool) {
    tools.value = tools.value.map((item) => (item.id === tool.id ? tool : item));
    showSuccess('De wijzigingen zijn opgeslagen.');
}

async function onDeleted(tool) {
    tools.value = tools.value.filter((item) => item.id !== tool.id);
    // Eerst navigeren: na een navigatie worden meldingen gewist.
    await backToList();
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
    <button v-if="selectedId" type="button" class="back" @click="backToList">↩ Terug naar de lijst</button>
    <div>
        <template v-if="selectedId">
            <template v-if="selected">
                <p class="title">{{ selected.sticker_number }} – {{ selected.name }} bewerken</p>
                <ToolForm :key="selected.id" :tool="selected" @saved="onSaved" @deleted="onDeleted" />
            </template>
            <p v-else-if="!loading && !error">Dit gereedschap bestaat niet.</p>
        </template>

        <template v-else>
            <p>Selecteer een apparaat uit de lijst:</p>
            <ul v-if="!error" class="tool-list">
                <li v-for="tool in tools" :key="tool.id">
                    <RouterLink class="tool-link" :to="{ name: 'beheer.edit', params: { tool: tool.id } }">
                        {{ tool.sticker_number }} – {{ tool.name }}
                    </RouterLink>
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
