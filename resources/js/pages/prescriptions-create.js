// ==========================================
// Prescription Create Page - prescriptions-create.js
// ==========================================

let medicineIndex = 0;
let searchTimeout;
let createdPrescriptionId = null;

document.addEventListener('DOMContentLoaded', function() {
    const patientSearch = document.getElementById('patient-search');
    const patientDropdown = document.getElementById('patient-dropdown');

    if (!patientSearch || !patientDropdown) return;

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
                            html += '<div class="dropdown-item" onclick="window.selectPatient(this)"' +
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
                        patientDropdown.innerHTML = '<div class="dropdown-item text-muted">No patients found</div>';
                        patientDropdown.classList.remove('d-none');
                    }
                })
                .catch(err => {
                    console.error('Search error:', err);
                    patientDropdown.innerHTML = '<div class="dropdown-item text-muted">Error searching</div>';
                    patientDropdown.classList.remove('d-none');
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('#patient-search') && !e.target.closest('#patient-dropdown')) {
            patientDropdown.classList.add('d-none');
        }
    });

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

    const sexFormatted = sex ? (sex.charAt(0).toUpperCase() + sex.slice(1)) : 'N/A';
    document.getElementById('info-unique-id').textContent = uniqueId;
    document.getElementById('info-name').value = name;
    document.getElementById('info-age').value = age;
    document.getElementById('info-sex').value = sexFormatted;
    document.getElementById('prescription-date').value = new Date().toISOString().split('T')[0];
    document.getElementById('existing-patient-info').classList.remove('d-none');

    fetch('/patients/unique/' + encodeURIComponent(uniqueId))
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showPatientHistory(data.data);
            }
        })
        .catch(err => console.error('Error fetching patient details:', err));
};

window.showPatientHistory = function(p) {
    const wrapper = document.getElementById('patient-history-wrapper');
    if (!wrapper) return;

    let historyHtml = '';

    if (p.prescriptions && p.prescriptions.length > 0) {
        historyHtml += '<div class="history-section">' +
            '<div class="history-label"><i class="fas fa-prescription-bottle-alt me-1"></i> Prescription History (' + p.prescriptions.length + ')</div>' +
            '<div class="history-items">';
        p.prescriptions.slice(0, 5).forEach(pr => {
            const problems = pr.problem ? (typeof pr.problem === 'string' ? JSON.parse(pr.problem) : pr.problem) : [];
            historyHtml += '<div class="history-item">' +
                '<i class="fas fa-calendar-alt"></i>' +
                '<span>' + (pr.prescription_date || 'N/A') + ' - ' + (problems.length > 0 ? problems.join(', ') : 'No problems') + '</span>' +
                '</div>';
        });
        if (p.prescriptions.length > 5) {
            historyHtml += '<div class="history-item text-muted"><i class="fas fa-ellipsis-h"></i> ...and ' + (p.prescriptions.length - 5) + ' more</div>';
        }
        historyHtml += '</div></div>';
    }

    if (p.lab_test_reports && p.lab_test_reports.length > 0) {
        historyHtml += '<div class="history-section">' +
            '<div class="history-label"><i class="fas fa-vial me-1"></i> Lab Test Reports (' + p.lab_test_reports.length + ')</div>' +
            '<div class="history-items">';
        p.lab_test_reports.slice(0, 3).forEach(lr => {
            historyHtml += '<div class="history-item">' +
                '<i class="fas fa-flask"></i>' +
                '<span>' + (lr.test_name || 'Lab Test') + ' - ' + (lr.date || 'N/A') + '</span>' +
                '</div>';
        });
        if (p.lab_test_reports.length > 3) {
            historyHtml += '<div class="history-item text-muted"><i class="fas fa-ellipsis-h"></i> ...and ' + (p.lab_test_reports.length - 3) + ' more</div>';
        }
        historyHtml += '</div></div>';
    }

    wrapper.innerHTML = historyHtml;
}

window.addProblem = function() {
    const container = document.getElementById('problems-container');
    const div = document.createElement('div');
    div.className = 'dynamic-row problem-row';
    div.innerHTML = '<div class="row g-2 align-items-center">' +
        '<div class="col"><input type="text" name="problem[]" class="form-control-custom" placeholder="e.g., Fever, Cough, Headache"></div>' +
        '<div class="col-auto"><button type="button" class="btn-remove" onclick="removeProblem(this)"><i class="fas fa-times"></i></button></div>' +
        '</div>';
    container.appendChild(div);
    updateProblemButtons();
}

window.removeProblem = function(button) {
    button.closest('.problem-row').remove();
    updateProblemButtons();
}

function updateProblemButtons() {
    const rows = document.querySelectorAll('.problem-row');
    rows.forEach(row => {
        row.querySelector('button').disabled = rows.length <= 1;
    });
}

window.addTest = function() {
    const container = document.getElementById('tests-container');
    const div = document.createElement('div');
    div.className = 'dynamic-row test-row';
    div.innerHTML = '<div class="row g-2 align-items-center">' +
        '<div class="col"><input type="text" name="tests[]" class="form-control-custom" placeholder="e.g., Blood Test, X-Ray, MRI"></div>' +
        '<div class="col-auto"><button type="button" class="btn-remove" onclick="removeTest(this)"><i class="fas fa-times"></i></button></div>' +
        '</div>';
    container.appendChild(div);
    updateTestButtons();
}

window.removeTest = function(button) {
    button.closest('.test-row').remove();
    updateTestButtons();
}

function updateTestButtons() {
    const rows = document.querySelectorAll('.test-row');
    rows.forEach(row => {
        row.querySelector('button').disabled = rows.length <= 1;
    });
}

// Medicine search functions
window.addMedicineSearch = function() {
    const container = document.getElementById('medicines-container');
    const div = document.createElement('div');
    div.className = 'medicine-search-row';
    div.innerHTML = '<div class="row g-3 align-items-center">' +

        '<!-- 1. Brand Name -->' +
        '<div class="col-md-3">' +
        '    <div class="search-input-wrapper position-relative">' +
        '        <input type="text" class="form-control-custom medicine-search-input" placeholder="Search medicine..." onkeyup="searchMedicine(this, event)">' +
        '        <div class="medicine-dropdown search-dropdown d-none"></div>' +
        '    </div>' +
        '</div>' +

        '<!-- 2. Dosage -->' +
        '<div class="col-md-2">' +
        '    <div class="d-flex align-items-center border rounded px-2 bg-white" style="height: 42px;">' +
        '        <select class="form-control-custom border-0 bg-transparent text-center px-1 fw-bold medicine-dose-1" style="width: auto;">' +
        '            <option value="0">0</option>' +
        '            <option value="0.5">½</option>' +
        '            <option value="1" selected>1</option>' +
        '        </select>' +
        '        <span class="text-muted mx-1">+</span>' +
        '        <select class="form-control-custom border-0 bg-transparent text-center px-1 fw-bold medicine-dose-2" style="width: auto;">' +
        '            <option value="0" selected>0</option>' +
        '            <option value="0.5">½</option>' +
        '            <option value="1">1</option>' +
        '        </select>' +
        '        <span class="text-muted mx-1">+</span>' +
        '        <select class="form-control-custom border-0 bg-transparent text-center px-1 fw-bold medicine-dose-3" style="width: auto;">' +
        '            <option value="0">0</option>' +
        '            <option value="0.5">½</option>' +
        '            <option value="1" selected>1</option>' +
        '        </select>' +
        '    </div>' +
        '</div>' +

        '<!-- 3. Timing (Before/After Meal) -->' +
        '<div class="col-md-2">' +
        '    <select class="form-control-custom medicine-timing">' +
        '        <option value="after">After Meal</option>' +
        '        <option value="before">Before Meal</option>' +
        '    </select>' +
        '</div>' +

        '<!-- 4. Duration -->' +
        '<div class="col-md-3">' +
        '    <div class="d-flex align-items-center gap-2">' +
        '        <input type="number" class="form-control-custom medicine-duration-num" placeholder="7" style="width: 80px;">' +
        '        <select class="form-control-custom medicine-duration-unit">' +
        '            <option value="Days" selected>Days</option>' +
        '            <option value="Weeks">Weeks</option>' +
        '            <option value="Months">Months</option>' +
        '        </select>' +
        '    </div>' +
        '</div>' +

        '<!-- 5. Add Button -->' +
        '<div class="col-md-2">' +
        '    <button class="btn-submit w-100" style="padding: 0.6rem 1rem;" title="Add Medicine" onclick="addMedicine(this)">' +
        '        <i class="fas fa-plus me-1"></i> Add' +
        '    </button>' +
        '</div>' +

        '<div class="col-12 mt-3 d-none selected-medicine">' +
        '    <div class="d-flex align-items-center gap-2 flex-wrap">' +
        '        <span class="badge bg-primary medicine-display-name"></span>' +
        '        <span class="badge bg-secondary medicine-display-dose"></span>' +
        '        <span class="badge bg-warning text-dark medicine-display-timing"></span>' +
        '        <span class="badge bg-info medicine-display-duration"></span>' +
        '        <button type="button" class="btn-remove" onclick="removeMedicineSearch(this)"><i class="fas fa-times"></i></button>' +
        '    </div>' +
        '</div>' +

        '<input type="hidden" class="medicine-id" name="medicines[' + medicineIndex + '][id]" value="">' +
        '<input type="hidden" class="medicine-name" name="medicines[' + medicineIndex + '][name]" value="">' +
        '<input type="hidden" class="medicine-strength" name="medicines[' + medicineIndex + '][strength]" value="">' +
        '<input type="hidden" class="medicine-generic" name="medicines[' + medicineIndex + '][generic_name]" value="">' +
        '<input type="hidden" class="medicine-dose-hidden" name="medicines[' + medicineIndex + '][dosage]" value="">' +
        '<input type="hidden" class="medicine-timing-hidden" name="medicines[' + medicineIndex + '][timing]" value="">' +
        '<input type="hidden" class="medicine-duration-hidden" name="medicines[' + medicineIndex + '][duration]" value="">' +
        '</div>';
    container.appendChild(div);
    medicineIndex++;
}

window.searchMedicine = function(input, event) {
    if (event.key === 'Enter') return;
    const term = input.value.trim();
    const wrapper = input.closest('.search-input-wrapper');
    const dropdown = wrapper.querySelector('.medicine-dropdown');

    if (term.length < 2) {
        dropdown.classList.add('d-none');
        return;
    }

    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetch('/medicines/autocomplete?term=' + encodeURIComponent(term))
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    dropdown.innerHTML = data.data.map(m => {
                        const displayName = m.brand_name + (m.generic_name ? ' (' + m.generic_name + ')' : '') + (m.strength ? ' - ' + m.strength : '');
                        return '<div class="dropdown-item" onclick="selectMedicine(this, \'' + m.id + '\', \'' + m.brand_name.replace(/'/g, "\\'") + '\', \'' + (m.generic_name || '').replace(/'/g, "\\'") + '\', \'' + (m.strength || '').replace(/'/g, "\\'") + '\')">' +
                            '<div class="fw-medium">' + m.brand_name + '</div>' +
                            (m.generic_name ? '<div class="small text-muted">' + m.generic_name + '</div>' : '') +
                            (m.strength ? '<div class="small text-muted">' + m.strength + '</div>' : '') +
                            '</div>';
                    }).join('');
                    dropdown.classList.remove('d-none');
                } else {
                    dropdown.innerHTML = '<div class="dropdown-item text-muted">No medicines found</div>';
                    dropdown.classList.remove('d-none');
                }
            });
    }, 300);
}

window.selectMedicine = function(el, id, brandName, genericName, strength) {
    const row = el.closest('.medicine-search-row');
    let displayName = brandName;
    if (genericName) displayName += ' (' + genericName + ')';
    if (strength) displayName += ' - ' + strength;

    row.querySelector('.medicine-id').value = id;
    row.querySelector('.medicine-name').value = brandName;
    row.querySelector('.medicine-generic').value = genericName || '';
    row.querySelector('.medicine-strength').value = strength || '';

    row.querySelector('.medicine-display-name').textContent = displayName;
    const dose1 = row.querySelector('.medicine-dose-1').value;
    const dose2 = row.querySelector('.medicine-dose-2').value;
    const dose3 = row.querySelector('.medicine-dose-3').value;
    row.querySelector('.medicine-display-dose').textContent = dose1 + '+' + dose2 + '+' + dose3;

    const timing = row.querySelector('.medicine-timing').value;
    row.querySelector('.medicine-display-timing').textContent = timing === 'before' ? 'Before Meal' : 'After Meal';

    const durationNum = row.querySelector('.medicine-duration-num').value || '7';
    const durationUnit = row.querySelector('.medicine-duration-unit').value;
    row.querySelector('.medicine-display-duration').textContent = durationNum + ' ' + durationUnit;

    row.querySelector('.selected-medicine').classList.remove('d-none');
    row.querySelector('.medicine-search-input').classList.add('d-none');
    row.querySelector('.medicine-dropdown').classList.add('d-none');
}

window.addMedicine = function(button) {
    const row = button.closest('.medicine-search-row');
    const name = row.querySelector('.medicine-name').value;
    const id = row.querySelector('.medicine-id').value;

     if (!name || !id) {
         window.Swal.fire('Error', 'Please select a medicine first', 'error');
         return;
     }

    const dose1 = row.querySelector('.medicine-dose-1').value;
    const dose2 = row.querySelector('.medicine-dose-2').value;
    const dose3 = row.querySelector('.medicine-dose-3').value;
    const dosage = dose1 + '+' + dose2 + '+' + dose3;

    const timing = row.querySelector('.medicine-timing').value;
    const durationNum = row.querySelector('.medicine-duration-num').value || '7';
    const durationUnit = row.querySelector('.medicine-duration-unit').value;
    const duration = durationNum + ' ' + durationUnit;

    row.querySelector('.medicine-dose-hidden').value = dosage;
    row.querySelector('.medicine-timing-hidden').value = timing;
    row.querySelector('.medicine-duration-hidden').value = duration;

    row.querySelector('.medicine-display-dose').textContent = dosage;
    row.querySelector('.medicine-display-timing').textContent = timing === 'before' ? 'Before Meal' : 'After Meal';
    row.querySelector('.medicine-display-duration').textContent = duration;

    row.querySelectorAll('select, input').forEach(el => el.disabled = true);
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-check"></i>';

    const removeBtn = row.querySelector('.selected-medicine .btn-outline-danger');
    if (removeBtn) removeBtn.onclick = function() { row.remove(); };
}

window.removeMedicineSearch = function(button) {
    button.closest('.medicine-search-row').remove();
}

// Form submission via AJAX
document.getElementById('prescription-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const patientId = document.getElementById('patient-id').value;
    const newPatientName = document.getElementById('new-patient-name')?.value;

    if (!patientId && !newPatientName) {
        window.Swal.fire('Error', 'Please select a patient or create a new patient', 'error');
        return;
    }

    const problems = [];
    document.querySelectorAll('.problem-row input[name="problem[]"]').forEach(input => {
        if (input.value.trim()) problems.push(input.value.trim());
    });

    const tests = [];
    document.querySelectorAll('.test-row input[name="tests[]"]').forEach(input => {
        if (input.value.trim()) tests.push(input.value.trim());
    });

    const medicines = [];
    document.querySelectorAll('.medicine-search-row').forEach(row => {
        const name = row.querySelector('.medicine-name').value;
        if (name) {
            medicines.push({
                id: row.querySelector('.medicine-id').value,
                name: name,
                dosage: row.querySelector('.medicine-dose-hidden').value,
                timing: row.querySelector('.medicine-timing-hidden').value,
                duration: row.querySelector('.medicine-duration-hidden').value,
                strength: row.querySelector('.medicine-strength').value,
                generic_name: row.querySelector('.medicine-generic').value
            });
        }
    });

    if (medicines.length === 0) {
        window.Swal.fire('Error', 'Please add at least one medicine', 'error');
        return;
    }

    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');
    submitBtn.disabled = true;
    btnText.textContent = 'Generating...';
    btnSpinner.classList.remove('d-none');

    const formData = new FormData(this);
    formData.set('problem', JSON.stringify(problems));
    formData.set('tests', JSON.stringify(tests));
    formData.set('medicines', JSON.stringify(medicines));

    const doctorId = this.querySelector('[name="doctor_id"]')?.value;
    if (!doctorId) {
        window.Swal.fire('Error', 'Doctor ID is missing. Please refresh the page or contact support.', 'error');
        submitBtn.disabled = false;
        btnText.textContent = 'Generate Prescription';
        btnSpinner.classList.add('d-none');
        return;
    }

    fetch(window.location.origin + '/prescriptions', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async res => {
        const text = await res.text();
        try {
            const data = JSON.parse(text);
            if (!res.ok) throw data;
            return data;
        } catch (e) {
            if (e instanceof SyntaxError) {
                console.error('Server response (not JSON):', text.substring(0, 500));
                throw { message: 'Server error - check logs', response: text.substring(0, 200) };
            }
            throw e;
        }
    })
    .then(data => {
        if (data.success) {
            createdPrescriptionId = data.prescription_id;
            document.getElementById('download-pdf').href = window.location.origin + '/prescriptions/' + createdPrescriptionId + '/download';
            document.getElementById('action-buttons').classList.add('d-none');
            document.getElementById('print-options').classList.remove('d-none');
            window.scrollTo({ top: document.getElementById('print-options').offsetTop, behavior: 'smooth' });
        } else {
            let msg = '<strong>' + (data.message || 'Error creating prescription') + '</strong>';
            if (data.errors) {
                msg += '<ul style="text-align:left;margin-top:10px;">';
                for (let field in data.errors) {
                    data.errors[field].forEach(err => {
                        msg += '<li>' + err + '</li>';
                    });
                }
                msg += '</ul>';
            }
            window.Swal.fire({ title: 'Error', html: msg, icon: 'error', width: '500px' });
            submitBtn.disabled = false;
            btnText.textContent = 'Generate Prescription';
            btnSpinner.classList.add('d-none');
        }
    })
    .catch(err => {
        console.error('Full error object:', err);
        let msg = '<strong>' + ((err && err.message) || 'Error creating prescription') + '</strong>';
        let errorList = document.getElementById('error-list');
        let errorDisplay = document.getElementById('error-display');

        errorList.innerHTML = '';
        if (err && err.errors) {
            msg += '<ul style="text-align:left;margin-top:10px;">';
            for (let field in err.errors) {
                if (Array.isArray(err.errors[field])) {
                    err.errors[field].forEach(e => {
                        msg += '<li>' + e + '</li>';
                        errorList.innerHTML += '<li>' + e + '</li>';
                    });
                } else {
                    msg += '<li>' + err.errors[field] + '</li>';
                    errorList.innerHTML += '<li>' + err.errors[field] + '</li>';
                }
            }
            msg += '</ul>';
            errorDisplay.classList.remove('d-none');
        } else {
            errorDisplay.classList.add('d-none');
        }

        window.Swal.fire({ title: 'Error', html: msg, icon: 'error', width: '500px' });
        submitBtn.disabled = false;
        btnText.textContent = 'Generate Prescription';
        btnSpinner.classList.add('d-none');
    });
});

window.resetForm = function() {
    document.getElementById('prescription-form').reset();
    document.getElementById('patient-id').value = '';
    document.getElementById('patient-search').value = '';
    document.getElementById('existing-patient-info').classList.add('d-none');
    document.getElementById('new-patient-form').classList.add('d-none');
    document.getElementById('new-patient-toggle').checked = false;
    const historyWrapper = document.getElementById('patient-history-wrapper');
    if (historyWrapper) historyWrapper.innerHTML = '';

    document.getElementById('problems-container').innerHTML = '<div class="dynamic-row problem-row">' +
        '<div class="row g-2 align-items-center">' +
        '<div class="col"><input type="text" name="problem[]" class="form-control-custom" placeholder="e.g., Fever, Cough, Headache"></div>' +
        '<div class="col-auto"><button type="button" class="btn-remove" onclick="removeProblem(this)" disabled>' +
        '<i class="fas fa-times"></i></button></div>' +
        '</div></div>';

    document.getElementById('tests-container').innerHTML = '<div class="dynamic-row test-row">' +
        '<div class="row g-2 align-items-center">' +
        '<div class="col"><input type="text" name="tests[]" class="form-control-custom" placeholder="e.g., Blood Test, X-Ray, MRI"></div>' +
        '<div class="col-auto"><button type="button" class="btn-remove" onclick="removeTest(this)" disabled>' +
        '<i class="fas fa-times"></i></button></div>' +
        '</div></div>';

    document.getElementById('medicines-container').innerHTML = '';
    medicineIndex = 0;

    document.getElementById('action-buttons').classList.remove('d-none');
    document.getElementById('print-options').classList.add('d-none');

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

window.printPrescription = function() {
    if (!createdPrescriptionId) {
        window.Swal.fire('Error', 'No prescription ID found. Please create a prescription first.', 'error');
        return;
    }
    window.open(window.location.origin + '/prescriptions/' + createdPrescriptionId + '/print-view', '_blank');
}
