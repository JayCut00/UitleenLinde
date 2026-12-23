import { ref } from 'vue';

/**
 * Meldingen voor de banner onder de navigatie (MessageBanner.vue), gedeeld door de hele app.
 *
 * Een melding heeft:
 * - type: 'error', 'success' of 'info'
 * - text: de tekst
 * - link: optioneel { to, text } voor een RouterLink achter de tekst
 * - persist: blijft staan bij de eerstvolgende paginawissel (bijvoorbeeld "Je bent uitgelogd"
 *   vlak voor het doorsturen naar de catalogus)
 */
const messages = ref([]);
let nextId = 1;

/** Succesmeldingen verdwijnen na zoveel milliseconden vanzelf. */
const SUCCESS_TIMEOUT = 6000;

function add(type, text, { link = null, persist = false } = {}) {
    const id = nextId++;
    messages.value.push({ id, type, text, link, persist });

    if (type === 'success') {
        setTimeout(() => dismiss(id), SUCCESS_TIMEOUT);
    }

    return id;
}

function dismiss(id) {
    messages.value = messages.value.filter((message) => message.id !== id);
}

function clear() {
    messages.value = [];
}

/**
 * Na een paginawissel: oude meldingen weg, behalve die met persist (die blijven één wissel staan).
 */
function clearAfterNavigation() {
    messages.value = messages.value
        .filter((message) => message.persist)
        .map((message) => ({ ...message, persist: false }));
}

export function useMessages() {
    return {
        messages,
        /** Eén foutmelding of een lijst (bijvoorbeeld validatiefouten van de server). */
        showError: (texts, options) => [texts].flat().forEach((text) => add('error', text, options)),
        showSuccess: (text, options) => add('success', text, options),
        showInfo: (text, options) => add('info', text, options),
        dismiss,
        clear,
        clearAfterNavigation,
    };
}
