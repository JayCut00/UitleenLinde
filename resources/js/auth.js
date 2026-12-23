/**
 * Logt in met e-mail en wachtwoord.
 * Geeft null terug als het lukt, en anders een foutmelding voor de gebruiker.
 */
export async function login(email, password) {
    try {
        // Laravel zet hiermee de XSRF-TOKEN-cookie; zonder dat token weigert het de POST.
        await fetch('/sanctum/csrf-cookie', { credentials: 'same-origin' });

        const response = await fetch('/api/login', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-XSRF-TOKEN': readCookie('XSRF-TOKEN'),
            },
            body: JSON.stringify({ email, password }),
        });

        if (response.ok) {
            return null;
        }

        if (response.status === 422) {
            const data = await response.json();
            return Object.values(data.errors ?? {}).flat()[0] ?? data.message;
        }

        if (response.status === 429) {
            return 'Te veel pogingen. Wacht een minuut en probeer het opnieuw.';
        }

        throw new Error(`Inloggen mislukt (status ${response.status})`);
    } catch (e) {
        console.error(e);
        return 'Inloggen is niet gelukt. Probeer het later opnieuw.';
    }
}

function readCookie(name) {
    const match = document.cookie.match(new RegExp(`(?:^|; )${name}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : '';
}

/**
 * Vraagt de server of er iemand is ingelogd.
 * GET /api/user geeft de ingelogde gebruiker terug, of 401 als er niemand is ingelogd.
 */
export async function isLoggedIn() {
    try {
        const response = await fetch('/api/user', {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });

        return response.ok;
    } catch {
        return false;
    }
}
