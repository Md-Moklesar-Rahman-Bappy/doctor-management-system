// ==========================================
// Prescription Create Page - prescriptions-create.js
// ==========================================

import MedicineSearch from '../components/medicine-search.js';

let medicineIndex = 0;
let searchTimeout;
let createdPrescriptionId = null;

document.addEventListener('DOMContentLoaded', function() {
    const patientSearch = document.getElementById('patient-search');
    const patientDropdown = document.getElementById('patient-dropdown');

    if (!patientSearch || !patientDropdown) return;

    // Patient search with live AJAX
    patientSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = this.value.trim();

        if (searchTerm.length < 2) {
            patientDropdown.classList.add('d-none');
            patientDropdown.innerHTML = '';
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch('/patients/autocomplete?term=' + encodeURIComponent(searchTerm))
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data && data.data.length > 0) {
                        let html = '';
                        data.data.forEach(p => {
                            html += '<div class="px-3 py-2 hover-bg-light cursor-pointer" onclick="window.selectPatient(this)"' +
                                ' data-id="' + p.id + '"' +
                                ' data-unique-id="' + p.unique_id + '"' +
                                ' data-name="' + p.patient_name.replace(/"/g, '&quot;') + '"' +
                                ' data-age="' + p.age + '"' +
                                ' data-sex="' + p.sex + '">' +
                                '<span class="fw-medium">' + p.unique_id + '</span> - ' + p.patient_name +
                                '<span class="text-muted small ms-2">Age: ' + p.age + ', ' + p.sex + '</span>' +
                                '</div>';
                        });
                        patientDropdown.innerHTML = html;
                        patientDropdown.classList.remove('d-none');
                    } else {
                        patientDropdown.innerHTML = '<div class="px-3 py-2 text-muted">No patients found</div>';
                        patientDropdown.classList.remove('d-none');
                    }
                })
                .catch(err => {
                    console.error('Search error:', err);
                    patientDropdown.innerHTML = '<div class="px-3 py-2 text-muted">Error searching</div>';
                    patientDropdown.classList.remove('d-none');
                });
        }, 300);
    });

    // Close dropdown on click outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#patient-search') && !e.target.closest('#patient-dropdown')) {
            patientDropdown.classList.add('d-none');
        }
    });

    // New patient toggle
    const newPatientToggle = document.getElementById('new-patient-toggle');
    if (newPatientToggle) {
        newPatientToggle.addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('new-patient-form').classList.remove('d-none');
                document.getElementById('existing-patient-info').classList.add('d-none');
                document.getElementById('patient-id').value = '';
                document.getElementById('patient-search').value = '';
            } else {
                document.getElementById('new-patient-form').classList.add('d-none');
            }
        });
    }
});

// Global function for patient selection
window.selectPatient = function(el) {
    const id = el.getAttribute('data-id');
    const uniqueId = el.getAttribute('data-unique-id');
    const name = el.getAttribute('data-name');
    const age = el.getAttribute('data-age');
    const sex = el.getAttribute('data-sex');
    const dropdown = document.getElementById('patient-dropdown');

    document.getElementById('patient-id').value = id;
    document.getElementById('patient-search').value = uniqueId + ' - ' + name;
    dropdown.classList.add('d-none');
    dropdown.innerHTML = '';

    document.getElementById('new-patient-toggle').checked = false;
    document.getElementById('new-patient-form').classList.add('d-none');

    // Show basic info
    const sexFormatted = sex ? (sex.charAt(0).toUpperCase() + sex.slice(1)) : 'N/A';
    document.getElementById('info-unique-id').textContent = uniqueId;
    document.getElementById('info-name').value = name;
    document.getElementById('info-age').value = age;
    document.getElementById('info-sex').value = sexFormatted;
    document.getElementById('prescription-date').value = new Date().toISOString().split('T')[0];
    document.getElementById('existing-patient-info').classList.remove('d-none');

    // Fetch full details
    fetch('/patients/unique/' + encodeURIComponent(uniqueId))
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showPatientHistory(data.data);
            }
        })
        .catch(err => console.error('Patient details error:', err));
};

function showPatientHistory(p) {
    const infoDiv = document.getElementById('existing-patient-info');
    let historyHtml = '';

    if (p.prescriptions && p.prescriptions.length > 0) {
        historyHtml += '<div class="mt-3"><label class="small text-muted">Prescription History (' + p.prescriptions.length + ')</label>' +
            '<div class="border rounded p-2 bg-white" style="max-height: 150px; overflow-y: auto;">';
        p.prescriptions.slice(0, 5).forEach(pr => {
            const problems = pr.problem ? (typeof pr.problem === 'string' ? JSON.parse(pr.problem) : pr.problem) : [];
            historyHtml += '<div class="small py-1 border-bottom">' +
                '<i class="fas fa-prescription-bottle-alt text-primary me-1"></i>' +
                (pr.prescription_date || 'N/A') + ' - ' + (problems.length > 0 ? problems.join(', ') : 'No problems') +
                '</div>';
        });
        if (p.prescriptions.length > 5) {
            historyHtml += '<div class="small text-muted py-1">...and ' + (p.prescriptions.length - 5) + ' more</div>';
        }
        historyHtml += '</div></div>';
    }

    if (p.lab_test_reports && p.lab_test_reports.length > 0) {
        historyHtml += '<div class="mt-3"><label class="small text-muted">Lab Test Reports (' + p.lab_test_reports.length + ')</label>' +
            '<div class="border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">';
        p.lab_test_reports.slice(0, 3).forEach(lr => {
            historyHtml += '<div class="small py-1 border-bottom">' +
                '<i class="fas fa-vial text-info me-1"></i>' +
                (lr.test_name || 'Lab Test') + ' - ' + (lr.date || 'N/A') +
                '</div>';
        });
        historyHtml += '</div></div>';
    }

    const historyContainer = document.getElementById('patient-history');
    if (historyContainer) {
        historyContainer.innerHTML = historyHtml;
    }
}
