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

    const keywordDropdown = document.querySelector(
        '.archive-dropdown.keyword'
    );

    const keywordInputs = Array.from(
        document.querySelectorAll(
            '.archive-dropdown.keyword input[type="checkbox"]'
        )
    );

    const keywordClear = document.querySelector(
        '.archive-dropdown-clear.keyword'
    );

    function getSelectedKeywords() {
        return keywordInputs
            .filter(input => input.checked)
            .map(input => input.value);
    }

    keywordInputs.forEach(input => {
        input.addEventListener('change', () => {

            clearTimeout(debounceTimer);

            searchEssays();

        });
    });

    keywordClear?.addEventListener('click', () => {

        keywordInputs.forEach(input => {
            input.checked = false;
        });

        clearTimeout(debounceTimer);

        searchEssays();

    });

    const tagsDropdown = document.querySelector(
        '.archive-dropdown.tags'
    );

    const tagsInputs = Array.from(
        document.querySelectorAll('.archive-dropdown.tags input[type="checkbox"]')
    );

    const tagsClear = document.querySelector(
        '.archive-dropdown-clear.tags'
    );

    function getSelectedTags() {
        return tagsInputs
            .filter(input => input.checked)
            .map(input => input.value);
    }

    tagsInputs.forEach(input => {
        input.addEventListener('change', () => {
            clearTimeout(debounceTimer);

            searchEssays();
        })
    })

    tagsClear?.addEventListener('click', () => {
        tagsInputs.forEach(input => {
            input.checked = false;
        });

        clearTimeout(debounceTimer);

        searchEssays();
    })

    const navigation = performance.getEntriesByType('navigation')[0];

    if (navigation?.type === 'reload') {

        const currentUrl = new URL(window.location.href);

        let hasKeys = false;

        for (const key of [...currentUrl.searchParams.keys()]) {
            if(!hasKeys) hasKeys = true;
            currentUrl.searchParams.delete(key);

        }

        keywordInputs.forEach(input => {
            input.checked = false;
        });

        if(hasKeys) {
            currentUrl.searchParams.delete('essay_page');

            window.history.replaceState(null, '', currentUrl);

            searchEssays();
        }
    }


    async function searchEssays() {
        controller?.abort();

        const request = new AbortController();
        controller = request;

        const search = input.value.trim();
        const url = new URL(form.action, window.location.origin);

        const currentUrl = new URL(window.location.href)


        if (search) {
            url.searchParams.set('essay_search', search);
        } else {
            url.searchParams.delete('essay_search');
        }

        url.searchParams.delete('essay_page');


        for(const key of [...currentUrl.searchParams.keys()]) {
            if(
                key === 'essay_keyword' ||
                key.startsWith('essay_keyword[')
            ) {
                currentUrl.searchParams.delete(key);
            }
        }


        getSelectedKeywords().forEach(keyword => {
            url.searchParams.append(
                'essay_keyword[]',
                keyword
            )
        })

        for (const key of [...url.searchParams.keys()]) {
            if (
                key === 'essay_tag_filter' ||
                key.startsWith('essay_tag_filter[')
            ) {
                url.searchParams.delete(key);
            }
        }

        getSelectedTags().forEach(tag => {
            url.searchParams.append('essay_tag_filter[]', tag);
        });




        document.addEventListener('click', event => {

            if (
                keywordDropdown &&
                !keywordDropdown.contains(event.target)
            ) {
                keywordDropdown.open = false;
            }

            if(
                tagsDropdown &&
                !tagsDropdown.contains(event.target)
            ) {
                tagsDropdown.open = false;
            }

        });

        keywordDropdown?.addEventListener('keydown', event => {

            if (event.key === 'Escape' && keywordDropdown.open) {

                event.preventDefault();

                keywordDropdown.open = false;

                keywordDropdown.querySelector('summary')?.focus();

            }

        });

        tagsDropdown?.addEventListener('keydown', event => {

            if(event.key === 'Escape' && tagsDropdown.open) {
                event.preventDefault();

                tagsDropdown.open = false;

                tagsDropdown.querySelector('.summary')?.focus();
            }
        })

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