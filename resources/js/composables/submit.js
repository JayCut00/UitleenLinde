import axios from 'axios';

/*
 * @param {FormData} data  de velden van het formulier, eventueel met een foto
 * @param {number|null} id  het apparaat dat wordt bijgewerkt
 */
export async function saveTool(data, id = null) {
    if (id) {
        data.append('_method', 'PUT');
    }

    try {
        const response = await axios.post(id ? `/api/tools/${id}` : '/api/tools', data);
        return { tool: response.data };
    } catch (e) {
        if (e.response?.status === 422 && e.response.data.errors) {
            return { errors: Object.values(e.response.data.errors).flat() };
        }
        console.error(e);
        return { errors: ['Het apparaat kon niet worden opgeslagen. Probeer het later opnieuw.'] };
    }
}

export async function restoreTool(id) {
    try {
        const { data } = await axios.post(`/api/tools/${id}/restore`);
        return data;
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
        await axios.delete(`/api/tools/${tool.id}`);
        return true;
    } catch (e) {
        console.error(e);
        return false;
    }
};
