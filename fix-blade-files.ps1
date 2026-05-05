# Fix remaining Blade files to use external JS

$base = "C:\xampp\htdocs\doctor\resources\views"

# 1. Fix lab-tests/index.blade.php
$file = "$base\lab-tests\index.blade.php"
$content = Get-Content $file -Raw

$oldText = @'
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    const dropdown = document.getElementById('lab-test-dropdown');
    const autocompleteUrl = '{{ route("lab-tests.autocomplete") }}';
    let debounceTimer;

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
                        dropdown.innerHTML = data.data.map(item =>
                            '<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom" onclick="selectLabTest(\'' + item.test + '\', \'' + item.code + '\')">' +
                                '<div class="d-flex justify-content-between align-items-start">' +
                                    '<div>' +
                                        '<span class="fw-medium">' + item.test + '</span>' +
                                        (item.code ? '<br><small class="text-muted">Code: ' + item.code + '</small>' : '') +
                                    '</div>' +
                                    (item.department ? '<span class="badge bg-light text-dark border">' + item.department + '</span>' : '') +
                                '</div>' +
                            '</div>'
                        ).join('');
                        dropdown.classList.remove('d-none');
                    } else if (dropdown) {
                        dropdown.innerHTML = '<div class="px-3 py-3 text-muted text-center">No tests found</div>';
                        dropdown.classList.remove('d-none');
                    }
                });
        }, 300);
    });

    window.selectLabTest = function(testName, code) {
        searchInput.value = testName;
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
            inputId: 'searchInput',
            dropdownId: 'lab-test-dropdown',
            url: '{{ route("lab-tests.autocomplete") }}',
            renderItem: function(item) {
                return `<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom" 
                             onclick="selectLabTest('${item.test}', '${item.code}')">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="fw-medium">${item.test}</span>
                                    ${item.code ? '<br><small class="text-muted">Code: ' + item.code + '</small>' : ''}
                                </div>
                                ${item.department ? '<span class="badge bg-light text-dark border">' + item.department + '</span>' : ''}
                            </div>
                        </div>`;
            }
        });

        window.selectLabTest = function(testName, code) {
            document.getElementById('searchInput').value = testName;
            document.getElementById('lab-test-dropdown').classList.add('d-none');
        };
    });
    </script>
@endpush>
'@

$content = $content.Replace($oldText, $newText)
Set-Content $file -Value $content -NoNewline

Write-Output "lab-tests/index.blade.php updated!"

# 2. Fix lab_test_reports/index.blade.php
$file = "$base\lab_test_reports\index.blade.php"
$content = Get-Content $file -Raw

$oldText = @'
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    if (!searchInput) return;

    const dropdown = document.getElementById('autocomplete-dropdown');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const term = this.value.trim();

        if (term.length < 2) {
            if (dropdown) dropdown.classList.add('d-none');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch('{{ route("patients.autocomplete") }}?term=' + encodeURIComponent(term))
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data.length > 0 && dropdown) {
                        dropdown.innerHTML = data.data.map(item =>
                            `<div class="px-3 py-2 hover-bg-light cursor-pointer" onclick="window.location='/lab-test-reports?search=${encodeURIComponent(item.unique_id)}'">
                                <span class="fw-medium">${item.unique_id}</span> - ${item.patient_name}
                            </div>`
                        ).join('');
                        dropdown.classList.remove('d-none');
                    } else if (dropdown) {
                        dropdown.classList.add('d-none');
                    }
                });
        }, 300);
    });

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
            inputId: 'search-input',
            dropdownId: 'autocomplete-dropdown',
            url: '{{ route("patients.autocomplete") }}',
            renderItem: function(item) {
                return `<div class="px-3 py-2 hover-bg-light cursor-pointer" 
                             onclick="window.location='/lab-test-reports?search=${encodeURIComponent(item.unique_id)}'">
                            <span class="fw-medium">${item.unique_id}</span> - ${item.patient_name}
                        </div>`;
            }
        });
    });
    </script>
@endpush>
'@

$content = $content.Replace($oldText, $newText)
Set-Content $file -Value $content -NoNewline

Write-Output "lab_test_reports/index.blade.php updated!"

# 3. Fix problems/index.blade.php
$file = "$base\problems\index.blade.php"
if (Test-Path $file) {
    $content = Get-Content $file -Raw
    
    $newText = @'
@push('scripts')
    @vite(['resources/js/components/autocomplete.js'])
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        new Autocomplete({
            inputId: 'search-input',
            dropdownId: 'problem-dropdown',
            url: '{{ route("problems.autocomplete") }}',
            renderItem: function(item) {
                return `<div class="px-3 py-2 hover-bg-light cursor-pointer" 
                             onclick="window.location='/problems?search=${encodeURIComponent(item.name)}'">
                            <span class="fw-medium">${item.name}</span>
                        </div>`;
            }
        });
    });
    </script>
@endpush>
'@
    
    $content = $content -replace '@push\(.scripts.\)[\s\S]*?</script>\s*@endpush', $newText
    Set-Content $file -Value $content -NoNewline
    Write-Output "problems/index.blade.php updated!"
}

Write-Output "All Blade files updated successfully!"
