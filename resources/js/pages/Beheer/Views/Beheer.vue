<script>

</script>
<template>
<div class="beheer">
    <nav class="card" aria-label="Beheer">
        <ul>
            <li><RouterLink class="link" :to="{ name: 'beheer.overzicht' }">• Overzicht</RouterLink></li>
            <li><RouterLink class="link" :to="{ name: 'beheer.add' }">• Apparaat toevoegen</RouterLink></li>
            <li><RouterLink class="link" :to="{ name: 'beheer.edit' }">• Apparaat bewerken</RouterLink></li>
        </ul>
    </nav>

    <div class="card">
        <RouterView />
    </div>
</div>
</template>
<style scoped>
.link {
    color: #466c43;
    font-weight: bold;
}

.beheer {
    display: grid;
    grid-template-columns: minmax(180px, 20%) minmax(0, 1fr);
    align-items: start;
    gap: 1rem;
    padding: 20px 10px;
}

@media (max-width: 700px) {
    .beheer {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>
