<script setup>
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { isLoggedIn, isVolunteer, loggedIn, logout } from '../auth';
import { useMessages } from '../composables/messages';

const router = useRouter();

onMounted(isLoggedIn);

const { showError, showSuccess } = useMessages();
const open = ref(false);

function closeOnFocusLeave(event) {
	if (!event.currentTarget.contains(event.relatedTarget)) {
		open.value = false;
	}
}

async function handleLogout() {
	open.value = false;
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
			<RouterLink class="navbar__brand" to="/" aria-label="Buurthuis De Linde - home">
				<img class="navbar__logo" src="/leaf.svg" alt="" />
				<span>Buurthuis De Linde</span>
			</RouterLink>

			<div class="navbar__links">
				<RouterLink class="navbar__link" to="/catalogus">Catalogus</RouterLink>
                <RouterLink v-if="isVolunteer" class="navbar__link" :to="{ name: 'beheer.overzicht' }">Beheer</RouterLink>
				<div
					v-if="loggedIn"
					class="dropdown"
					@mouseenter="open = true"
					@mouseleave="open = false"
					@focusin="open = true"
					@focusout="closeOnFocusLeave"
					@keydown.esc="open = false"
				>
					<button
						type="button"
						class="dropdown__toggle"
						aria-label="Accountmenu"
						aria-haspopup="true"
						:aria-expanded="open"
						@click="open = !open"
					>
						<img class="user" src="/usericon.svg" alt="" />
					</button>
					<Transition name="fade">
						<ul v-if="open" class="menu">
							<li>
								<RouterLink to="/wachtwoord" @click="open = false">Wachtwoord veranderen</RouterLink>
							</li>
							<li>
								<button type="button" @click="handleLogout">Uitloggen</button>
							</li>
						</ul>
					</Transition>
				</div>
			</div>
		</nav>
		<div class="navbar__divider" aria-hidden="true"></div>
	</header>
</template>

<style scoped>
.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown__toggle {
  display: flex;
  align-items: center;
  padding: 0.65rem;
  border: 0;
  background: none;
  cursor: pointer;
}

.menu {
  position: absolute;
  top: 100%;
  right: 0;
  min-width: 200px;
  margin: 0;
  padding: 4px 0;
  list-style: none;
  background: white;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  z-index: 10;
}

.menu a,
.menu button {
  display: block;
  width: 100%;
  padding: 8px 12px;
  border: 0;
  background: none;
  color: #333;
  font: inherit;
  text-align: left;
  text-decoration: underline;
  cursor: pointer;
}

.menu a:hover,
.menu a:focus-visible,
.menu button:hover,
.menu button:focus-visible {
  background: #f2f2f2;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.navbar {
	position: sticky;
	top: 0;
	z-index: 100;
	background: #fff;
	box-shadow: 0 5px 16px rgb(34 55 38 / 5%);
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
	color: #466c43;
	font-weight: 600;
	text-decoration: none;
	transition: background-color 150ms ease, color 150ms ease;
}

.navbar__link:hover,
.navbar__link:focus-visible {
	color: #466c43;
    text-decoration: underline;
    text-decoration-thickness: 3px;
}

.user {
	width: 24px;
	height: 24px;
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
