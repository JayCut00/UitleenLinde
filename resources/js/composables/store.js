import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useMessages } from './messages';
import { saveTool } from './submit';

const { showError } = useMessages();

async function get(url) {
    const response = await fetch(`/api/${url}`, { headers: { Accept: 'application/json' } });

    if (!response.ok) {
        throw Object.assign(new Error(`${url} ophalen mislukt (status ${response.status})`), { status: response.status });
    }

    return response.json();
}

// Gedeeld tussen de pagina's, zodat "Terugzetten" ook het overzicht bijwerkt.
const tools = ref([]);

//Getters
export function useStore() {
    const tool = ref(null);
    const accessories = ref([]);
    const categories = ref([]);
    const loading = ref(true);
    const error = ref(false);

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

export const statuses = [
    { value: 'in_orde', label: 'Beschikbaar' },
    { value: 'kapot', label: 'Kapot' },
    { value: 'in_reparatie', label: 'In reparatie' },
];

// Gereedschap toevoegen
export function useToolForm(tool) {
    const { categories, fetchCategories } = useStore();
    onMounted(fetchCategories);

    const form = ref({
        category_id: tool?.category_id ?? '',
        name: tool?.name ?? '',
        description: tool?.description ?? '',
        loan_period_days: tool?.loan_period_days ?? '',
        safety_warning: tool?.safety_warning ?? '',
        status: tool?.status ?? 'in_orde',
    });

    const hasWarning = ref(Boolean(tool?.safety_warning));

    watch(hasWarning, (value) => {
        if (!value) {
            form.value.safety_warning = '';
        }
    });

    const file = ref(null);
    const previewUrl = ref(null);

    function clearPreview() {
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value);
        }
    }

    function choosePhoto(event) {
        const selected = event.target.files[0];
        if (!selected || !selected.type.startsWith('image/')) return;

        clearPreview();
        file.value = selected;
        previewUrl.value = URL.createObjectURL(selected);
    }

    onBeforeUnmount(clearPreview);

    const photoSrc = computed(() => {
        if (previewUrl.value) return previewUrl.value;
        if (tool?.photo_path) return `/${tool.photo_path}`;
        return '/geen-foto.svg';
    });

    function save() {
        const data = new FormData();
        for (const [key, value] of Object.entries(form.value)) {
            data.append(key, value);
        }
        if (file.value) data.append('photo', file.value);

        return saveTool(data, tool?.id ?? null);
    }

    return { categories, form, hasWarning, file, previewUrl, photoSrc, choosePhoto, save };
}

