import { ref } from 'vue';
import { useMessages } from './messages';

const { showError } = useMessages();

async function get(url) {
    const response = await fetch(`/api/${url}`, { headers: { Accept: 'application/json' } });

    if (!response.ok) {
        throw Object.assign(new Error(`${url} ophalen mislukt (status ${response.status})`), { status: response.status });
    }

    return response.json();
}

export function useStore() {
    const tools = ref([]);
    const tool = ref(null);
    const accessories = ref([]);
    const categories = ref([]);
    const loading = ref(true);
    const error = ref(false);

    // Haalt elke [ref, url] tegelijk op en zet het antwoord in de ref.
    async function load(...requests) {
        loading.value = true;
        error.value = false;

        try {
            await Promise.all(requests.map(async ([target, url]) => (target.value = await get(url))));
        } catch (e) {
            console.error(e);
            error.value = true;
            showError(e.status === 404
                ? 'Dit gereedschap bestaat niet.'
                : 'De gegevens konden niet worden geladen. Probeer het later opnieuw.');
        } finally {
            loading.value = false;
        }
    }

    return {
        tools, tool, accessories, categories, loading, error,
        fetchTools: () => load([tools, 'tools']),
        fetchTool: (id) => load([tool, `tools/${id}`], [accessories, `tools/${id}/accessories`]),
        fetchCategories: () => load([categories, 'categories']),
    };
}
