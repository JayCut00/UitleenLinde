<script setup>
import { onMounted } from 'vue';
import { useStore } from '../../../composables/store';

const { tools, fetchTools } = useStore();

function formatStatus(status) {
    return status
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

onMounted(fetchTools);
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
            <tr v-for="tool in tools" :key="tool.id">
                <td>{{ tool.sticker_number }}</td>
                <td class="link">
                    <RouterLink :to="{ name: 'beheer.edit', params: { tool: tool.id } }">
                        {{ tool.name }}
                    </RouterLink>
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
