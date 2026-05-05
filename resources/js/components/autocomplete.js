// ==========================================
// Reusable Autocomplete Component - autocomplete.js
// ==========================================

class Autocomplete {
    constructor(config) {
        this.inputId = config.inputId;
        this.dropdownId = config.dropdownId;
        this.url = config.url;
        this.onSelect = config.onSelect || null;
        this.minLength = config.minLength || 2;
        this.debounceMs = config.debounceMs || 300;
        this.renderItem = config.renderItem || this.defaultRender.bind(this);
        
        this.timer = null;
        this.init();
    }

    init() {
        const input = document.getElementById(this.inputId);
        const dropdown = document.getElementById(this.dropdownId);
        if (!input || !dropdown) return;

        input.addEventListener('input', () => {
            clearTimeout(this.timer);
            const term = input.value.trim();
            
            if (term.length < this.minLength) {
                dropdown.classList.add('d-none');
                return;
            }

            this.timer = setTimeout(() => {
                fetch(`${this.url}?term=${encodeURIComponent(term)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.data && data.data.length > 0) {
                            dropdown.innerHTML = data.data.map(item => this.renderItem(item)).join('');
                            dropdown.classList.remove('d-none');
                        } else {
                            dropdown.innerHTML = '<div class="px-3 py-2 text-muted">No results found</div>';
                            dropdown.classList.remove('d-none');
                        }
                    })
                    .catch(err => {
                        console.error('Autocomplete error:', err);
                        dropdown.innerHTML = '<div class="px-3 py-2 text-muted">Error searching</div>';
                        dropdown.classList.remove('d-none');
                    });
            }, this.debounceMs);
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('d-none');
            }
        });
    }

    defaultRender(item) {
        return `<div class="px-3 py-2 hover-bg-light cursor-pointer" onclick="window.selectSearchItem(this)" 
                     data-id="${item.id || ''}" data-name="${item.name || item.brand_name || item.patient_name || ''}">
                    ${item.name || item.brand_name || item.patient_name || item.test || 'N/A'}
                </div>`;
    }
}

window.Autocomplete = Autocomplete;
