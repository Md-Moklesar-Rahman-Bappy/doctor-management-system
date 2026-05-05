// ==========================================
// Prescription Edit Page - prescriptions-edit.js
// ==========================================

// Note: MedicineSearch should be loaded separately or defined here

// Initialize MedicineSearch for edit form
// Note: startIndex should be passed from the Blade template as a data attribute
window.medicineSearchInstance = null;

document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('medicines-container');
    const startIndex = container ? parseInt(container.dataset.startIndex || '0') : 0;
    
    window.medicineSearchInstance = new MedicineSearch({
        container: '#medicines-container',
        startIndex: startIndex,
        onSelect: function(row, data) {
            console.log('Medicine added:', data);
        }
    });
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
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('prescription-form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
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

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Updating...';

        const formData = new FormData(this);
        // Add medicine, problem, test data as JSON
        formData.append('medicines_json', JSON.stringify(medicines));
        formData.append('problems_json', JSON.stringify(problems));
        formData.append('tests_json', JSON.stringify(tests));

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Success', 'Prescription updated successfully', 'success')
                .then(() => {
                    window.location.href = data.redirect || '/prescriptions';
                });
            } else {
                Swal.fire('Error', data.message || 'Something went wrong', 'error');
            }
        })
        .catch(err => {
            console.error('Submit error:', err);
            Swal.fire('Error', 'Failed to update prescription', 'error');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
});
