import { readCookie } from '../auth';

/**
 * Slaat een apparaat op. Zonder id wordt het een nieuw apparaat, met id wordt dat apparaat bijgewerkt.
 *
 * Geeft { tool } terug als het gelukt is, en anders { errors } met foutmeldingen voor de gebruiker.
 *
 * @param {FormData} data  de velden van het formulier, eventueel met een foto
 * @param {number|null} id  het apparaat dat wordt bijgewerkt
 */
export async function saveTool(data, id = null) {
    // Een foto kan alleen mee met POST. Laravel leest _method=PUT en behandelt het als een update.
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
