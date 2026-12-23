<script setup>
import { onMounted, ref } from 'vue';

const tools = ref([]);

onMounted(async () => {
    const response = await fetch('/api/tools');

    if (!response.ok) {
        throw new Error('De materialen konden niet worden geladen');
    }

    tools.value = await response.json();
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
            </tr>
        </thead>
        <tbody>
            <tr v-for="tool in tools" :key="tool.id">
                <td>{{ tool.sticker_number }}</td>
                <td>{{ tool.name }}</td>
                <td>{{ tool.description }}</td>
                <td>{{ tool.loan_period_days }}</td>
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

</style>
