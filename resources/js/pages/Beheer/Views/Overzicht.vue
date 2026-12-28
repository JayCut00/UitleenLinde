<script setup>
import { onMounted, ref } from 'vue';
import { useMessages } from '../../../composables/messages';

const { showError } = useMessages();

const tools = ref([]);

function formatStatus(status) {
    return status
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

onMounted(async () => {
    try {
        const response = await fetch('/api/tools', { headers: { Accept: 'application/json' } });

        if (!response.ok) {
            throw new Error(`Gereedschap ophalen mislukt (status ${response.status})`);
        }

        tools.value = await response.json();
    } catch (e) {
        console.error(e);
        showError('De materialen konden niet worden geladen.');
    }
});
</script>

<template>
    <table class="table">
        <thead>
            <tr>
                <th>Sticker nummer</th>
                <th>Naam</th>
                <th>Omschrijving</th>
                <th>Uitleenperiode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="tool in tools" :key="tool.sticker_number">
                <td>{{ tool.sticker_number }}</td>
                <td class="link">
                    <RouterLink :to="{ name: 'overview', params: { tool: tool.id } }">{{ tool.name }}</RouterLink>
                </td>
                <td>{{ tool.description }}</td>
                <td>{{ tool.loan_period_days }}</td>
                <td>{{ formatStatus(tool.status) }}</td>
            </tr>
        </tbody>
    </table>
</template>

<style scoped>
.table {
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid #cccccc6e;
    border-radius: 10px;
    overflow: hidden;
}

th,
td {
    padding: 5px;
    border-right: 1px solid #cccccc6e;
    border-bottom: 1px solid #cccccc6e;
}

th:last-child,
td:last-child {
    border-right: none;
}

tbody tr:last-child td {
    border-bottom: none;
}

.link a {
    color: #466c43;
    font-weight: 600;
    text-decoration: none;
}

.link a:hover,
.link a:focus-visible {
    color: #2b4229;
    text-decoration: underline;
}
</style>
