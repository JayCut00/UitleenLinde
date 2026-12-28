<script setup>
defineProps({
    categories: { type: Array, required: true },
})

const selected = defineModel({ default: '' });
const search = defineModel('search', { default: '' });
</script>
<template>
    <header class="catnav">
        <nav class="navbar" aria-label="catalogusnavigatie">
            <select v-model="selected" class="navbar__select" aria-label="Categorie">
                <option value="">Alle categorieën</option>
                <option v-for="category in categories" :key="category" :value="category">
                    {{ category }}
                </option>
            </select>

            <input
                v-model="search"
                class="search_input"
                type="search"
                placeholder="Zoeken..."
                aria-label="Zoeken in de catalogus"
            />
        </nav>
    </header>
</template>
<style scoped>
.search_input {
    padding: 0.4rem 0.8rem;
    border: 1px solid #e9eee7;
    border-radius: 8px;
    font: inherit;
}

.catnav {
    position: sticky;
    top: 77px;
    z-index: 90;
    margin-top: 10px;
}

.navbar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 10px;
    height: 50px;
    background: #fff;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
}

.navbar__select {
    padding: 0.4rem 0.8rem;
    border: 1px solid #e9eee7;
    border-radius: 8px;
    background: #edf4e9;
    color: #466c43;
    font: inherit;
    cursor: pointer;
}
</style>
