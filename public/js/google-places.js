(function () {
    'use strict';
    const fields = window.tdPlacesFields || [];
    window.initTdPlaces = async function () {
        try {
            const { AutocompleteSuggestion, AutocompleteSessionToken } = await google.maps.importLibrary('places');
            fields.forEach(function (config) {
                const input = document.getElementById(config.id);
                if (!input || input.dataset.tdPlacesInitialized) return;
                input.dataset.tdPlacesInitialized = 'true';
                input.setAttribute('autocomplete', 'off');
                input.setAttribute('role', 'combobox');
                input.setAttribute('aria-autocomplete', 'list');
                input.setAttribute('aria-expanded', 'false');
                const wrapper = document.createElement('div');
                wrapper.className = 'td-place-wrapper';
                input.parentNode.insertBefore(wrapper, input);
                wrapper.appendChild(input);
                const list = document.createElement('div');
                list.className = 'td-place-suggestions';
                list.id = 'td-place-list-' + config.id;
                list.setAttribute('role', 'listbox');
                input.setAttribute('aria-controls', list.id);
                wrapper.appendChild(list);
                let token = null, timer, sequence = 0, activeIndex = -1;
                const clear = function () { list.replaceChildren(); list.style.display = 'none'; activeIndex = -1; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); };
                const coordinates = function (location) {
                    ['latitude', 'longitude'].forEach(function (axis) {
                        const target = config[axis] && document.getElementById(config[axis]);
                        if (target) target.value = location ? location[axis === 'latitude' ? 'lat' : 'lng']() : '';
                    });
                };
                input.addEventListener('input', function () {
                    clearTimeout(timer); const request = ++sequence; const query = input.value.trim();
                    coordinates(null); input.dataset.tdPlaceSelected = ''; clear();
                    if (query.length < 3) { if (!query) token = null; return; }
                    timer = setTimeout(async function () {
                        try {
                            if (!token) token = new AutocompleteSessionToken();
                            const result = await AutocompleteSuggestion.fetchAutocompleteSuggestions({input: query, sessionToken: token});
                            if (request !== sequence) return;
                            clear();
                            (result.suggestions || []).forEach(function (suggestion) {
                                const prediction = suggestion.placePrediction;
                                if (!prediction) return;
                                const button = document.createElement('button');
                                button.type = 'button'; button.className = 'td-place-item'; button.textContent = prediction.text.toString();
                                button.id = list.id + '-option-' + list.children.length;
                                button.setAttribute('role', 'option');
                                button.setAttribute('aria-selected', 'false');
                                button.addEventListener('mousedown', function (event) { event.preventDefault(); });
                                button.addEventListener('click', async function (event) {
                                    event.stopPropagation();
                                    clearTimeout(timer); const selection = ++sequence; clear(); token = null;
                                    try {
                                        const place = prediction.toPlace();
                                        await place.fetchFields({fields: ['formattedAddress', 'location']});
                                        if (selection !== sequence) return;
                                        input.value = place.formattedAddress || prediction.text.toString();
                                        coordinates(place.location || null);
                                        input.dataset.tdPlaceSelected = place.location ? 'true' : '';
                                        input.dispatchEvent(new CustomEvent('td:place-selected', {bubbles: true, detail: {place: place}}));
                                        input.dispatchEvent(new Event('change', {bubbles: true}));
                                    } catch (error) { console.error('Google Place Details error:', error); }
                                });
                                list.appendChild(button);
                            });
                            if (!list.children.length) return;
                            const branding = document.createElement('div'); branding.className = 'td-place-branding';
                            branding.textContent = 'Google Maps'; branding.setAttribute('translate', 'no'); list.appendChild(branding);
                            list.style.display = 'block'; input.setAttribute('aria-expanded', 'true');
                        } catch (error) { if (request === sequence) clear(); console.error('Google Places error:', error); }
                    }, 350);
                });
                document.addEventListener('click', function (event) { if (!wrapper.contains(event.target)) { clearTimeout(timer); ++sequence; clear(); } });
                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') { clearTimeout(timer); ++sequence; clear(); return; }
                    const options = Array.from(list.querySelectorAll('.td-place-item'));
                    if (!options.length || list.style.display === 'none') return;
                    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                        event.preventDefault();
                        if (event.key === 'ArrowDown') activeIndex = (activeIndex + 1) % options.length;
                        else activeIndex = activeIndex <= 0 ? options.length - 1 : activeIndex - 1;
                        options.forEach(function (option, index) {
                            option.setAttribute('aria-selected', index === activeIndex ? 'true' : 'false');
                            option.classList.toggle('td-place-active', index === activeIndex);
                        });
                        input.setAttribute('aria-activedescendant', options[activeIndex].id);
                        options[activeIndex].scrollIntoView({block: 'nearest'});
                    } else if (event.key === 'Enter' && activeIndex >= 0) {
                        event.preventDefault();
                        options[activeIndex].click();
                    }
                });
            });
        } catch (error) { console.error('Google Places initialization error:', error); }
    };
}());
