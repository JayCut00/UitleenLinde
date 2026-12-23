<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import { useMessages } from '../../../composables/messages';

const { showError } = useMessages();

const route = useRoute();

const tool = ref(null);
const loading = ref(true);
// De foutmelding zelf staat in de banner; dit houdt alleen de lege pagina verborgen.
const error = ref(false);

async function fetchTool() {
    try {
        const response = await fetch(`/api/tools/${route.params.tool}`, {
            headers: { Accept: 'application/json' },
        });

        if (response.status === 404) {
            error.value = true;
            showError('Dit gereedschap bestaat niet.');
            return;
        }

        if (!response.ok) {
            throw new Error(`Gereedschap ophalen mislukt (status ${response.status})`);
        }

        tool.value = await response.json();
    } catch (e) {
        console.error(e);
        error.value = true;
        showError('Het gereedschap kon niet worden geladen. Probeer het later opnieuw.');
    } finally {
        loading.value = false;
    }
}

onMounted(fetchTool);
</script>

<template>
    <RouterLink :to="{name: 'catalogus'}"><p class="returnButton">↩Terug naar overzicht</p></RouterLink>
    <p v-if="loading" role="status">Gereedschap wordt geladen...</p>
    <div v-else-if="!error" class="card-grid">
        <div class="card">
            <span
                class="status"
                :class="{ 'status--unavailable': tool.status !== 'in_orde' }"
            >
                {{ tool.status_label }}
            </span>
            <div class="product_photo">
                <img v-if="tool.photo_path" :src="`/${tool.photo_path}`" :alt="tool.name" />
            </div>
        </div>
        <div class="card">
            <div class="product_details">
                <h1 class="article_name">{{ tool.name }}</h1>
                <p>Categorie: {{ tool.category.name }}</p>
                <p>Leentermijn: {{ tool.loan_period_days }} dagen</p>
                <hr>
                <article>
                <p class="title">Beschrijving</p><hr>
                    <p class="description">{{ tool.description }}</p>
                </article>
            </div>
        </div>
        <div class="card" v-if="tool.safety_warning">
            <p class="title">Veiligheidswaarschuwing</p><br>
            {{ tool.safety_warning }}</div>
    </div>
</template>

<style scoped>
.description {
    margin-top: 20px;
    padding-left: 10px;
}
.title {
    font-weight: bold;
    text-align: center;
}
.returnButton {
    color: #466c43;
    font-weight: bold;
    padding-left: 10px;
    padding-top: 10px;
}

hr {
    opacity: 0.5;
}

article {
    margin-top: 70px;
    border-radius: 10px;
    width: 100%;
    color: #466c43;
    padding: 10px;
    overflow-wrap: anywhere;
    background: #466c433d;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);

}

.status {
    color: #ffffff;
    font-weight: 600;
    border: 1px solid #466c43;
    border-radius: 10px;
    padding: 5px;
    background: #466c43;
}

.status--unavailable {
    border-color: #a33a2c;
    background: #a33a2c;
}

.article_name {
    font-weight: bold;
}

.product_details {
    align-self: stretch;
    margin-left: 10px;
}

.product_photo {
    margin: auto;
}
</style>
