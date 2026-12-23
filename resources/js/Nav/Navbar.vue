<script setup>
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { isLoggedIn, loggedIn, logout } from '../auth';
import { useMessages } from '../composables/messages';

const router = useRouter();

// Bij het laden van de app één keer vragen of er iemand is ingelogd.
onMounted(isLoggedIn);

const { showError, showSuccess } = useMessages();

async function handleLogout() {
	if (await logout()) {
		showSuccess('Je bent uitgelogd.', { persist: true });
		router.push({ name: 'catalogus' });
	} else {
		showError('Uitloggen is niet gelukt. Probeer het opnieuw.');
	}
}
</script>

<template>
	<header class="navbar">
		<nav class="navbar__inner" aria-label="Hoofdnavigatie">
			<RouterLink class="navbar__brand" to="/" aria-label="Buurthuis Linde - home">
				<img class="navbar__logo" src="/leaf.svg" alt="" />
				<span>Buurthuis Linde</span>
			</RouterLink>

			<div class="navbar__links">
				<RouterLink class="navbar__link" to="/catalogus">Catalogus</RouterLink>
				<button v-if="loggedIn" type="button" class="navbar__link" @click="handleLogout">Uitloggen</button>
                <RouterLink v-if="loggedIn" class="navbar__link" to="/beheer/overzicht">Beheer</RouterLink>
			</div>
		</nav>
		<div class="navbar__divider" aria-hidden="true"></div>
	</header>
</template>

<style scoped>
.navbar {
	position: sticky;
	top: 0;
	z-index: 100;
	background: #fff;
	box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
}

.navbar__inner {
	min-height: 76px;
	max-width: 1200px;
	margin: 0 auto;
	padding: 0 2rem;
	display: flex;
	align-items: center;
	justify-content: space-between;
}

.navbar__brand {
	display: inline-flex;
	align-items: center;
	gap: 0.7rem;
	color: #769b70;
	font-size: 1.2rem;
	font-weight: 700;
	text-decoration: none;
}

.navbar__logo {
	width: 36px;
	height: 36px;
	object-fit: contain;
}

.navbar__links {
	display: flex;
	align-items: center;
	gap: 0.5rem;
}

.navbar__link {
	cursor: pointer;
	padding: 0.65rem 1.15rem;
	border-radius: 999px;
	background: #edf4e9;
	color: #466c43;
	font-weight: 600;
	text-decoration: none;
	transition: background-color 150ms ease, color 150ms ease;
}

.navbar__link:hover,
.navbar__link:focus-visible {
	background: #769b70;
	color: #fff;
}

.navbar__divider {
	height: 1px;
	background: #e9eee7;
}

@media (max-width: 480px) {
	.navbar__inner {
		min-height: 66px;
		padding: 0 1rem;
	}

	.navbar__brand {
		gap: 0.45rem;
		font-size: 1rem;
	}

	.navbar__logo {
		width: 30px;
		height: 30px;
	}
}
</style>
