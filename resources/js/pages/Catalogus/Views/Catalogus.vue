<script setup>
import { computed, onMounted, ref } from 'vue';
import CatNav from '../Components/CatNav.vue';
import { useMessages } from '../../../composables/messages';

const { showError } = useMessages();

const loading = ref(true)
const error = ref(false)

const tools = ref([])
const selectedCategory = ref('')
const searchTerm = ref('')

onMounted(async () => {
    try {
        const response = await fetch('/api/tools', {
            headers: { Accept: 'application/json' },
        })

        if (!response.ok) {
            throw new Error(`Gereedschap ophalen mislukt (status ${response.status})`)
        }

        tools.value = await response.json()
    } catch (e) {
        console.error(e)
        error.value = true
        showError('Het gereedschap kon niet worden geladen. Probeer het later opnieuw.')
    } finally {
        loading.value = false
    }
})

const categories = computed(() => {
    return [...new Set(tools.value.map((tool) => tool.category.name))].sort()
})

const filteredTools = computed(() => {
    const term = searchTerm.value.trim().toLowerCase()

    return tools.value.filter((tool) => {
        const inCategory = !selectedCategory.value || tool.category.name === selectedCategory.value
        const matchesSearch = !term
            || tool.name.toLowerCase().includes(term)
            || tool.description?.toLowerCase().includes(term)

        return inCategory && matchesSearch
    })
})

</script>
<template>
<p v-if="loading" class="catalogus__message" role="status">Gereedschap wordt geladen...</p>
<template v-else-if="!error">
    <CatNav v-model="selectedCategory" v-model:search="searchTerm" :categories="categories" />
    <p v-if="!filteredTools.length" class="catalogus__message" role="status">
        Geen gereedschap gevonden<template v-if="searchTerm.trim()"> voor "{{ searchTerm.trim() }}"</template>.
    </p>
    <ul v-else class="catalogus">
        <li v-for="tool in filteredTools" :key="tool.id" class="catalogus__item">
            <span class="catalogus__category">{{ tool.category.name }}</span>
            <div class="product_foto"><RouterLink
                v-if="tool.photo_path"
                :to="{ name: 'overview', params: { tool: tool.id } }"
                class="catalogus__link"
            >
                <img class="catalogus__photo" :src="`/${tool.photo_path}`" :alt="tool.name" />
            </RouterLink>
            <RouterLink :to="{ name: 'overview', params: { tool: tool.id }}"><span class="catalogus__name">{{ tool.name }}</span></RouterLink>
            </div>
            <span
                class="catalogus__status"
                :class="{ 'catalogus__status--unavailable': tool.status !== 'in_orde' }"
            >
                {{ tool.status_label }}
            </span>
        </li>
    </ul>
    <hr>
    <footer>
        <p class="inloggen"><RouterLink :to="{ name: 'login'}">Inloggen voor vrijwilligers</RouterLink>

        </p>
    </footer>
</template>
</template>
<style scoped>
.inloggen {
    color: #466c43;
    font-weight: bold;
}
hr {
    height: 1px;
    color: #cfcfcf;
    background: #cfcfcf;
    font-size: 0;
    border: 0;
    opacity: 0.5;
}

.catalogus__link {
    display: block;
    width: 100%;
}
.catalogus__message {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    color: #223726;
    font-size: 18px;
    text-align: center;
}

.catalogus__status {
    color: #ffffff;
    font-size: 18px;;
    font-weight: 600;
    border: 1px solid #466c43;
    border-radius: 10px;
    padding: 5px;
    background: #466c43;
}

.catalogus__status--unavailable {
    border-color: #a33a2c;
    background: #a33a2c;
}

.catalogus {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
    list-style: none;
}

.catalogus__item {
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

.catalogus__category {
    padding: 0.2rem 0.6rem;
    border-radius: 5px;
    background: #edf4e9;
    color: #466c43;
    font-size: 18px;
}

.catalogus__name {
    color: #223726;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.catalogus__photo {
       aspect-ratio: 4 / 3;
       object-fit: scale-down;
       width: 100%;
}

@media (max-width: 480px) {
    .catalogus {
        padding: 1rem;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 0.75rem;
    }
}
</style>
