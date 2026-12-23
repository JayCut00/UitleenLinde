import { ref } from 'vue';


const messages = ref([]);
let nextId = 1;

const SUCCESS_TIMEOUT = 6000;
const ACTION_TIMEOUT = 10000;

function add(type, text, { link = null, persist = false, action = null } = {}) {
    const id = nextId++;
    messages.value.push({ id, type, text, link, persist, action });

    if (type === 'success') {
        setTimeout(() => dismiss(id), action ? ACTION_TIMEOUT : SUCCESS_TIMEOUT);
    }

    return id;
}

function dismiss(id) {
    messages.value = messages.value.filter((message) => message.id !== id);
}

function clear() {
    messages.value = [];
}

function clearAfterNavigation() {
    messages.value = messages.value
        .filter((message) => message.persist)
        .map((message) => ({ ...message, persist: false }));
}

export function useMessages() {
    return {
        messages,
        showError: (texts, options) => [texts].flat().forEach((text) => add('error', text, options)),
        showSuccess: (text, options) => add('success', text, options),
        showInfo: (text, options) => add('info', text, options),
        dismiss,
        clear,
        clearAfterNavigation,
    };
}
