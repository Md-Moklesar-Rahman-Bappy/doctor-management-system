// ==========================================
// Doctors Edit Page - doctors-edit.js
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    let degreeCount = document.querySelectorAll('.degree-row').length || 1;

    window.addDegree = function() {
        degreeCount++;
        const container = document.getElementById('degrees-container');

        const div = document.createElement('div');
        div.className = 'input-group mb-2 degree-row';
        div.innerHTML = `
            <input type="text" name="degrees[]" class="form-control"
                   placeholder="e.g., MD">
            <button type="button" class="btn btn-outline-danger" onclick="removeDegree(this)">
                <i class="fas fa-times"></i>
            </button>
        `;

        container.appendChild(div);
        updateRemoveButtons();
    };

    window.removeDegree = function(button) {
        button.closest('.degree-row').remove();
        degreeCount--;
        updateRemoveButtons();
    };

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.degree-row');
        rows.forEach(row => {
            const btn = row.querySelector('button');
            btn.disabled = rows.length <= 1;
        });
    }
});
