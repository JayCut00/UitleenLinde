<script setup>
import { ref } from 'vue';
import ToolForm from '../Components/Form.vue';
import { useMessages } from '../../../composables/messages';

const { showSuccess } = useMessages();

// Een nieuwe key maakt een nieuw, leeg formulier voor het volgende apparaat.
const formKey = ref(0);

function onSaved(tool) {
    showSuccess(`${tool.name} is opgeslagen met stickernummer ${tool.sticker_number}.`, {
        link: { to: { name: 'overview', params: { tool: tool.id } }, text: 'Bekijk het apparaat' },
    });
    formKey.value++;
}
</script>
<template>
    <p class="title">Apparaat toevoegen</p>
    <ToolForm :key="formKey" @saved="onSaved" />
</template>
<style scoped>
.title {
    color: #466c43;
    font-weight: bold;
}
</style>
