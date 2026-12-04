const config = document.querySelector('meta[name="website-presence"]');
const panel = document.querySelector('[data-online-users]');

function trackPresence(url, onUpdate) {
    let interval;
    let pending;

    async function send() {
        if (document.visibilityState !== 'visible' || pending) return;
        const request = new AbortController();
        pending = request;
        const timeout = setTimeout(() => request.abort(), 10000);
        try {
            const response = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': config.dataset.token },
                signal: request.signal,
            });
            if (!response.ok) throw new Error();
            if (onUpdate) {
                const snapshot = await response.json();
                if (pending === request) onUpdate(snapshot);
            }
        } catch {
            if (onUpdate && pending === request) onUpdate(null);
        } finally {
            clearTimeout(timeout);
            if (pending === request) pending = null;
        }
    }

    function stop() {
        clearInterval(interval);
        interval = null;
        pending?.abort();
        pending = null;
    }

    function syncVisibility() {
        if (document.visibilityState !== 'visible') {
            stop();
        } else if (!interval) {
            send();
            interval = setInterval(send, 30000);
        }
    }

    document.addEventListener('visibilitychange', syncVisibility);
    window.addEventListener('pagehide', stop);
    window.addEventListener('pageshow', syncVisibility);
    window.addEventListener('online', send);
    syncVisibility();
}

if (panel) {
    import('./online-accounts').then(({ startOnlineAccounts }) => startOnlineAccounts(trackPresence));
} else {
    trackPresence(config.content);
}
