<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const tool = ref(null);
const loading = ref(true);
const error = ref('');

async function fetchTool() {
    try {
        const response = await fetch(`/api/tools/${route.params.tool}`, {
            headers: { Accept: 'application/json' },
        });

        if (response.status === 404) {
            error.value = 'Dit gereedschap bestaat niet.';
            return;
        }

        if (!response.ok) {
            throw new Error(`Gereedschap ophalen mislukt (status ${response.status})`);
        }

        tool.value = await response.json();
    } catch (e) {
        console.error(e);
        error.value = 'Het gereedschap kon niet worden geladen. Probeer het later opnieuw.';
    } finally {
        loading.value = false;
    }
}

onMounted(fetchTool);
</script>

<template>
    <p v-if="loading" role="status">Gereedschap wordt geladen...</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <article v-else class="panels">
        <div class="details">
            <div class="product_photo">
                <img v-if="tool.photo_path" :src="`/${tool.photo_path}`" :alt="tool.name" />
            </div>
        </div>
        <div class="details">
            <div class="product_details">
                <h1 class="article_name">{{ tool.name }}</h1>
                <p>Categorie: {{ tool.category.name }}</p>
                <p>Status: {{ tool.status_label }}</p>
                <p>Leentermijn: {{ tool.loan_period_days }} dagen</p>
                <br>
                <button type="button" class="collapsible">▼ uitleen geschiedenis</button>
                <div class="content">
                    DATA HIER
                </div>
            </div>
        </div>
    </article>
</template>

<style scoped>
.collapsible {
  background-color: #eee;
  color: #444;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
}

.article_name {
    font-weight: bold;
}

.product_details {
    margin-left: 10px;
}

.product_photo {
    margin: auto;
}

.panels {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
    padding: 1rem;
    margin-left: 10px;
    margin-right: 10px;
}

.details {
    padding: 1rem;
    font-size: 18px;

    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.6rem;
    border: 1px solid #e9eee7;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
}
</style>
