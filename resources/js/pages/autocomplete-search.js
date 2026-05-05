// ==========================================
// Reusable Autocomplete Search - autocomplete-search.js
// For: patients, doctors, medicines, lab-tests, problems index pages
// ==========================================

class AutocompleteSearch {
    constructor(config) {
        this.inputId = config.inputId || 'search-input';
        this.dropdownId = config.dropdownId || 'search-dropdown';
        this.url = config.url || '/search';
        this.minLength = config.minLength || 2;
        this.delay = config.delay || 300;
        this.onSelect = config.onSelect || null;
        this.renderItem = config.renderItem || this.defaultRenderItem;

        this.searchTimeout = null;
        this.init();
    }

    init() {
        const input = document.getElementById(this.inputId);
        const dropdown = document.getElementById(this.dropdownId);

        if (!input || !dropdown) return;

        input.addEventListener('input', () => {
            clearTimeout(this.searchTimeout);
            const term = input.value.trim();

            if (term.length < this.minLength) {
                dropdown.classList.add('d-none');
                dropdown.innerHTML = '';
                return;
            }

            this.searchTimeout = setTimeout(() => {
                this.fetchResults(term);
            }, this.delay);
        });

        // Close on click outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest(`#${this.inputId}`) && !e.target.closest(`#${this.dropdownId}`)) {
                dropdown.classList.add('d-none');
            }
        });
    }

    fetchResults(term) {
        const dropdown = document.getElementById(this.dropdownId);

        fetch(`${this.url}?term=${encodeURIComponent(term)}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data && data.data.length > 0) {
                    let html = '';
                    data.data.forEach(item => {
                        html += this.renderItem(item);
                    });
                    dropdown.innerHTML = html;
                    dropdown.classList.remove('d-none');
                } else {
                    dropdown.innerHTML = '<div class="px-3 py-2 text-muted">No results found</div>';
                    dropdown.classList.remove('d-none');
                }
            })
            .catch(err => {
                console.error('Search error:', err);
                dropdown.innerHTML = '<div class="px-3 py-2 text-muted">Error searching</div>';
                dropdown.classList.remove('d-none');
            });
    }

    defaultRenderItem(item) {
        return `<div class="px-3 py-2 hover-bg-light cursor-pointer" 
                     onclick="window.selectSearchItem(this)" 
                     data-id="${item.id}" 
                     data-name="${item.name || item.patient_name || ''}">
                    <span class="fw-medium">${item.unique_id || ''}</span> - ${item.name || item.patient_name || 'N/A'}
                </div>`;
    }
}

window.AutocompleteSearch = AutocompleteSearch;
