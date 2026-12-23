<script setup>
import { useMessages } from '../composables/messages';

const { messages, dismiss } = useMessages();

function runAction(message) {
    dismiss(message.id);
    message.action.handler();
}
</script>

<template>
    <div v-if="messages.length" class="banner">
        <div
            v-for="message in messages"
            :key="message.id"
            class="banner__message"
            :class="`banner__message--${message.type}`"
            :role="message.type === 'error' ? 'alert' : 'status'"
        >
            <p class="banner__text">
                {{ message.text }}
                <RouterLink v-if="message.link" class="banner__link" :to="message.link.to">{{ message.link.text }}</RouterLink>
            </p>
            <button v-if="message.action" type="button" class="banner__action" @click="runAction(message)">
                {{ message.action.text }}
            </button>
            <button type="button" class="banner__close" aria-label="Melding sluiten" @click="dismiss(message.id)">×</button>
        </div>
    </div>
</template>

<style scoped>
.banner {
    max-width: 1200px;
    margin: 1rem auto 0;
    padding: 0 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.banner__message {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.75rem 1rem;
    border: 1px solid;
    border-radius: 10px;
    font-weight: 600;
    box-shadow: 0 5px 16px rgb(34 55 38 / 10%);
}

.banner__message--error {
    border-color: #a33a2c;
    background: #fbeeec;
    color: #a33a2c;
}

.banner__message--success {
    border-color: #466c43;
    background: #edf4e9;
    color: #2b4229;
}

.banner__message--info {
    border-color: #769b70;
    background: #ffffff;
    color: #223726;
}

.banner__text {
    overflow-wrap: anywhere;
}

.banner__link {
    margin-left: 0.25rem;
    text-decoration: underline;
}

.banner__action {
    flex-shrink: 0;
    margin-left: auto;
    padding: 0.2rem 0.8rem;
    border: 1px solid currentColor;
    border-radius: 999px;
    cursor: pointer;
}

.banner__action:hover,
.banner__action:focus-visible {
    background: #466c43;
    border-color: #466c43;
    color: #fff;
}

.banner__close {
    flex-shrink: 0;
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    opacity: 0.7;
}

.banner__close:hover,
.banner__close:focus-visible {
    opacity: 1;
}
</style>
