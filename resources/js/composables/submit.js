import { readCookie } from '../auth';

/*
 * @param {FormData} data  de velden van het formulier, eventueel met een foto
 * @param {number|null} id  het apparaat dat wordt bijgewerkt
 */
export async function saveTool(data, id = null) {
    if (id) {
        data.append('_method', 'PUT');
    }

    try {
        const response = await fetch(id ? `/api/tools/${id}` : '/api/tools', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-XSRF-TOKEN': readCookie('XSRF-TOKEN') },
            body: data,
        });

        if (response.status === 422) {
            return { errors: Object.values((await response.json()).errors).flat() };
        }
        if (!response.ok) {
            throw new Error(`Opslaan mislukt (status ${response.status})`);
        }

        return { tool: await response.json() };
    } catch (e) {
        console.error(e);
        return { errors: ['Het apparaat kon niet worden opgeslagen. Probeer het later opnieuw.'] };
    }
}

export async function restoreTool(id) {
    try {
        const response = await fetch(`/api/tools/${id}/restore`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-XSRF-TOKEN': readCookie('XSRF-TOKEN') },
        });

        return response.ok ? await response.json() : null;
    } catch (e) {
        console.error(e);
        return null;
    }
}

export const handleDelete = async (tool) => {
    if (!window.confirm(`Weet je zeker dat je ${tool.name} (${tool.sticker_number}) wil verwijderen?`)) {
        return null;
    }

    try {
        const response = await fetch(`/api/tools/${tool.id}`, {
            method: 'DELETE',
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-XSRF-TOKEN': readCookie('XSRF-TOKEN') },
        });

        return response.ok;
    } catch (e) {
        console.error(e);
        return false;
    }
};
