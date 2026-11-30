document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.archive-search');
    const input = document.querySelector('#essay-search');
    const results = document.querySelector('#archive-results');

    const h1 = document.querySelector('h1');
    if(h1) {
        h1.style.position = 'absolute';
        h1.style.opacity = '0';
    }

    if (!form || !input || !results) return;

    let debounceTimer;
    let controller;

    async function searchEssays() {
        controller?.abort();

        const request = new AbortController();
        controller = request;

        const search = input.value.trim();
        const url = new URL(form.action, window.location.origin);

        if (search) {
            url.searchParams.set('essay_search', search);
        } else {
            url.searchParams.delete('essay_search');
        }

        url.searchParams.delete('essay_page');

        results.classList.add('loading');
        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                signal: request.signal
            });

            if (!response.ok) {
                throw new Error('Search request failed.');
            }

            const html = await response.text();

            const doc = new DOMParser().parseFromString(
                html,
                'text/html'
            );

            const newResults = doc.querySelector('#archive-results');

            if (!newResults) {
                throw new Error('Search results not found.');
            }

            if (request.signal.aborted) return;

            results.innerHTML = newResults.innerHTML;

            window.history.replaceState(null, '', url);

        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
            }
        } finally {
            if (controller === request) {
                results.classList.remove('loading');
                results.setAttribute('aria-busy', 'false');
            }
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);

        controller?.abort();

        debounceTimer = setTimeout(searchEssays, 150);
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        clearTimeout(debounceTimer);
        searchEssays();
    });
});