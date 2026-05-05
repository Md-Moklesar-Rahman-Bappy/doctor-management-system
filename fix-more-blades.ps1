# Fix remaining Blade files

$base = "C:\xampp\htdocs\doctor\resources\views"

# 1. Fix medicines/index.blade.php
$file = "$base\medicines\index.blade.php"
$content = Get-Content $file -Raw

$oldText = @'
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('medicine-search');
    if (!searchInput) return;

    const dropdown = document.getElementById('medicine-dropdown');
    const autocompleteUrl = '{{ route("medicines.autocomplete") }}';
    let debounceTimer;

    // Highlight matching text
    function highlightText(text, term) {
        if (!term || !text) return text;
        try {
            const regex = new RegExp(`(${term})`, 'gi');
            return text.replace(regex, '<strong>$1</strong>');
        } catch (e) {
            return text;
        }
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const term = this.value.trim();

        if (term.length < 2) {
            dropdown.classList.add('d-none');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(autocompleteUrl + '?term=' + encodeURIComponent(term))
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data.length > 0 && dropdown) {
                        dropdown.innerHTML = data.data.map(item => {
                            const brandHtml = highlightText(item.brand_name, term);
                            const strengthHtml = item.strength ? ` - ${item.strength}` : '';
                            const genericHtml = item.generic_name ?
                                `<div class="small text-muted">${highlightText(item.generic_name, term)}</div>` : '';

                            return `<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom"
                                            onclick="selectMedicine('${item.brand_name.replace(/'/g, "\\'")}')">
                                    <div class="fw-medium">${brandHtml}${strengthHtml}</div>
                                    ${genericHtml}
                                    ${item.company_name ? '<small class="text-muted"><i class="fas fa-building me-1"></i>' + item.company_name + '</small>' : ''}
                                </div>`;
                        }).join('');

                        dropdown.classList.remove('d-none');
                    } else if (dropdown) {
                        dropdown.innerHTML = '<div class="px-3 py-3 text-muted text-center">No medicines found</div>';
                        dropdown.classList.remove('d-none');
                    }
                });
        }, 300);
    });

    window.selectMedicine = function(brandName) {
        searchInput.value = brandName;
        dropdown.classList.add('d-none');
    };

    document.addEventListener('click', function(e) {
        if (dropdown && !dropdown.contains(e.target) && e.target !== searchInput) {
            dropdown.classList.add('d-none');
        }
    });
});
</script>
@endpush>
'@

$newText = @'
@push('scripts')
    @vite(['resources/js/components/autocomplete.js'])
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        new Autocomplete({
            inputId: 'medicine-search',
            dropdownId: 'medicine-dropdown',
            url: '{{ route("medicines.autocomplete") }}',
            renderItem: function(item) {
                return `<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom"
                                onclick="selectMedicine('${item.brand_name}')">
                            <div class="fw-medium">${item.brand_name}${item.strength ? ' - ' + item.strength : ''}</div>
                            ${item.generic_name ? '<div class="small text-muted">' + item.generic_name + '</div>' : ''}
                        </div>`;
            }
        });

        window.selectMedicine = function(brandName) {
            document.getElementById('medicine-search').value = brandName;
            document.getElementById('medicine-dropdown').classList.add('d-none');
        };
    });
    </script>
@endpush>
'@

$content = $content.Replace($oldText, $newText)
Set-Content $file -Value $content -NoNewline
Write-Output "medicines/index.blade.php updated!"

# 2. Fix prescriptions/edit.blade.php
$file = "$base\prescriptions\edit.blade.php"
$content = Get-Content $file -Raw

$oldText = @'
@push('scripts')
<script src="{{ asset('js/medicine-search.js') }}"></script>
<script>
// Initialize MedicineSearch for edit form
window.medicineSearchInstance = new MedicineSearch({
    container: '#medicines-container',
    startIndex: {{ $prescription->medicines ? count($prescription->medicines) : 0 }},
    onSelect: function(row, data) {
        console.log('Medicine added:', data);
    }
});

// Problem functions
function addProblem() {
    const container = document.getElementById('problems-container');

    const div = document.createElement('div');
    div.className = 'input-group mb-2 problem-row';
    div.innerHTML = `
        <input type="text" name="problem[]" class="form-control"
               placeholder="e.g., Fever">
        <button type="button" class="btn btn-outline-danger" onclick="removeProblem(this)">
            <i class="fas fa-times"></i>
        </button>
    `;

    container.appendChild(div);
    updateProblemButtons();
}

function removeProblem(button) {
    button.closest('.problem-row').remove();
    updateProblemButtons();
}

function updateProblemButtons() {
    const rows = document.querySelectorAll('.problem-row');
    rows.forEach(row => {
        const btn = row.querySelector('button');
        btn.disabled = rows.length <= 1;
    });
}

// Test functions
function addTest() {
    const container = document.getElementById('tests-container');

    const div = document.createElement('div');
    div.className = 'input-group mb-2 test-row';
    div.innerHTML = `
        <input type="text" name="tests[]" class="form-control"
               placeholder="e.g., Blood Test">
        <button type="button" class="btn btn-outline-danger" onclick="removeTest(this)">
            <i class="fas fa-times"></i>
        </button>
    `;

    container.appendChild(div);
    updateTestButtons();
}

function removeTest(button) {
    button.closest('.test-row').remove();
    updateTestButtons();
}

function updateTestButtons() {
    const rows = document.querySelectorAll('.test-row');
    rows.forEach(row => {
        const btn = row.querySelector('button');
        btn.disabled = rows.length <= 1;
    });
}

// Form submission via AJAX
document.getElementById('prescription-form').addEventListener('submit', function(e) {
    e.preventDefault();

    // Collect problems (optional)
    const problems = [];
    document.querySelectorAll('.problem-row input[name="problem[]"]').forEach(input => {
        if (input.value.trim()) {
            problems.push(input.value.trim());
        }
    });

    // Collect tests (optional)
    const tests = [];
    document.querySelectorAll('.test-search-row').forEach(row => {
        const name = row.querySelector('.test-name')?.value;
        if (name) {
            tests.push({
                id: row.querySelector('.test-id')?.value,
                name: name,
                code: row.querySelector('.test-code')?.value
            });
        }
    });

    // Collect medicines using the reusable module
    const medicines = window.medicineSearchInstance.getMedicinesData();

    if (medicines.length === 0) {
        Swal.fire('Error', 'Please add at least one medicine', 'error');
        return;
    }

    const submitBtn = document.querySelector('#prescription-form button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Updating...';

    const formData = new FormData(this);
'@

$newText = @'
@push('scripts')
    @vite(['resources/js/pages/prescriptions-edit.js'])
@endpush>
'@

$content = $content.Replace($oldText, $newText)
Set-Content $file -Value $content -NoNewline
Write-Output "prescriptions/edit.blade.php updated!"

Write-Output "All remaining Blade files updated!"
