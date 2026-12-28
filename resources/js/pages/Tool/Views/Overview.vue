<script setup>
import { onMounted } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import { useStore } from '../../../composables/store';

const route = useRoute();
const { tool, accessories, loading, error, fetchTool } = useStore();

onMounted(() => fetchTool(route.params.tool));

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
                <p class="category">{{ tool.category.name }}</p>
                <h1 class="article_name">{{ tool.name }}</h1>
                <p class="term">Leentermijn: {{ tool.loan_period_days }} dagen</p>
                <p class="description">{{ tool.description }}</p>
                <div v-if="accessories.length" class="accessoires">
                    <p class="accessoires_title">Meegeleverde accessoires</p>
                    <ul>
                        <li v-for="accessory in accessories" :key="accessory.id">
                            <template v-if="accessory.quantity">{{ accessory.quantity }}× </template>{{ accessory.name }}
                        </li>
                    </ul>
                </div>
                <div v-else class="accessoires">
                    <p class="accessoires_title">Meegeleverde accessoires</p>
                    <p class="accessoires_body">Dit product wordt zonder accessoires geleverd.</p>
                </div>
            </div>
        </div>
        <div class="card" v-if="tool.safety_warning">
            <p class="title">Veiligheidswaarschuwing</p><br>
            {{ tool.safety_warning }}</div>
    </div>
</template>

<style scoped>
.accessoires_title {
    padding-bottom: 5px;
    font-weight: bold;
    font-size: 20px;
}
.accessoires {
    padding-top: 20px;
}

.term {
    position: absolute;
    top: 0;
    right: 0;
    border-radius: 5px;
    padding: 5px;
    background: #e8f8e7;
    font-weight: bold;
}
.category {
    color: #466c43;
    font-weight: bold;
    font-size: 16px;
    padding-bottom: 5px;
}
.description {
    margin-top: 20px;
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
    font-size: 28px;
}

.product_details {
    position: relative;
    align-self: stretch;
    margin-left: 10px;
}

.product_photo {
    margin: auto;
}
</style>
