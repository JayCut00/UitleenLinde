<template>
    <section class="not-found">
        <h1 class="not-found__title">Pagina niet gevonden</h1>
        <p class="not-found__text">Deze pagina bestaat niet of is verplaatst.</p>
        <RouterLink class="not-found__link" :to="{ name: 'catalogus' }">Naar de catalogus</RouterLink>
    </section>
</template>
<style scoped>
.not-found {
    max-width: 1200px;
    margin: 0 auto;
    padding: 4rem 2rem;
    color: #223726;
    font-size: 18px;
    text-align: center;
}

.not-found__title {
    font-size: 32px;
    font-weight: 600;
}

.not-found__text {
    margin: 1rem 0 2rem;
}

.not-found__link {
    display: inline-block;
    padding: 0.6rem 1.2rem;
    border-radius: 10px;
    background: #466c43;
    color: #ffffff;
    font-weight: 600;
}
</style>
