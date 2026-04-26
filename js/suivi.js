document.addEventListener('DOMContentLoaded', () => {
    // Set today's date by default
    const dateInput = document.getElementById('mealDate');
    if (dateInput) {
        dateInput.valueAsDate = new Date();
    }

    const form = document.getElementById('formSuivi');
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            saveMeal();
        });
    }

    const btnEffacer = document.getElementById('btnEffacer');
    if (btnEffacer) {
        btnEffacer.addEventListener('click', () => {
            if (confirm('Êtes-vous sûr de vouloir tout effacer ?')) {
                localStorage.removeItem('sakafo_journal');
                renderJournal();
            }
        });
    }

    // Initial render
    renderJournal();
});

function saveMeal() {
    const date = document.getElementById('mealDate').value;
    const proteines = document.getElementById('checkProteines').checked;
    const legumes = document.getElementById('checkLegumes').checked;
    const energie = document.getElementById('checkEnergie').checked;
    const notes = document.getElementById('mealNotes').value;

    const repas = {
        id: Date.now(),
        date: date,
        proteines: proteines,
        legumes: legumes,
        energie: energie,
        notes: notes
    };

    let journal = JSON.parse(localStorage.getItem('sakafo_journal') || '[]');
    journal.push(repas);

    // Sort logic newest first
    journal.sort((a, b) => new Date(b.date) - new Date(a.date));

    localStorage.setItem('sakafo_journal', JSON.stringify(journal));

    // Reset form checkboxes and notes
    document.getElementById('checkProteines').checked = false;
    document.getElementById('checkLegumes').checked = false;
    document.getElementById('checkEnergie').checked = false;
    document.getElementById('mealNotes').value = '';

    renderJournal();
}

function renderJournal() {
    const journalList = document.getElementById('journalList');
    if (!journalList) return;

    const journal = JSON.parse(localStorage.getItem('sakafo_journal') || '[]');

    if (journal.length === 0) {
        journalList.innerHTML = `
            <div style="text-align: center; color: var(--text-light); padding: 3rem; background: #fff; border-radius: var(--radius-md); border: 1px dashed var(--border);">
                Vous n'avez pas encore enregistré de repas.
            </div>
        `;
        analyzeNutrition([]);
        return;
    }

    journalList.innerHTML = '';

    journal.forEach(repas => {
        const d = new Date(repas.date);
        const dateStr = d.toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

        let badges = '';
        if (repas.proteines) badges += '<span class="badge" style="background:#E1F5FE; color:#0277BD; margin-right:5px;">🥩 Protéines</span>';
        if (repas.legumes) badges += '<span class="badge badge-green" style="margin-right:5px;">🥬 Vitamines</span>';
        if (repas.energie) badges += '<span class="badge badge-orange">🍚 Énergie</span>';

        if (!badges) badges = '<span style="color:var(--text-light); font-size:0.9rem;">Repas non équilibré renseigné</span>';

        // Delete button
        const delBtn = `<button onclick="deleteMeal(${repas.id})" style="background:none; border:none; color:red; cursor:pointer; font-size:1.2rem; margin-left: auto;">&times;</button>`;

        const html = `
            <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column;">
                <div style="display: flex; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">
                    <span style="font-weight: 700; color: var(--text-dark);">${dateStr}</span>
                    ${delBtn}
                </div>
                <div style="margin-bottom: 1rem;">
                    ${badges}
                </div>
                ${repas.notes ? `<p style="margin: 0; font-size: 0.9rem; color: var(--text-light); background: #f9f9f9; padding: 0.5rem; border-radius: 4px; font-style: italic;">"${repas.notes}"</p>` : ''}
            </div>
        `;

        journalList.innerHTML += html;
    });

    analyzeNutrition(journal);
}

function deleteMeal(id) {
    if (confirm('Supprimer cette entrée ?')) {
        let journal = JSON.parse(localStorage.getItem('sakafo_journal') || '[]');
        journal = journal.filter(r => r.id !== id);
        localStorage.setItem('sakafo_journal', JSON.stringify(journal));
        renderJournal();
    }
}

function analyzeNutrition(journal) {
    const alertBox = document.getElementById('nutritionAlert');
    if (!alertBox) return;

    if (journal.length < 3) {
        alertBox.innerHTML = "Enregistrez les repas sur plusieurs jours pour obtenir une analyse de l'alimentation de l'enfant.";
        alertBox.parentElement.style.borderLeftColor = "#B0BEC5";
        return;
    }

    // Check last 3 entries
    const recent = journal.slice(0, 3);
    let proteinCount = 0;

    recent.forEach(r => {
        if (r.proteines) proteinCount++;
    });

    if (proteinCount === 0) {
        alertBox.innerHTML = "<strong>Attention :</strong> L'enfant n'a pas consommé de protéines lors des 3 derniers repas enregistrés. Préparez un repas avec du niébé, arachide ou poisson séché (tsivakiny) pour éviter tout retard de croissance.";
        alertBox.parentElement.style.borderLeftColor = "red";
        alertBox.parentElement.style.backgroundColor = "#ffebee";
    } else if (proteinCount === 3) {
        alertBox.innerHTML = "<strong>Excellent !</strong> L'alimentation est riche en protéines. C'est parfait pour la croissance des muscles et du cerveau de l'enfant.";
        alertBox.parentElement.style.borderLeftColor = "var(--primary)";
        alertBox.parentElement.style.backgroundColor = "#e8f5e9";
    } else {
        alertBox.innerHTML = "L'alimentation de l'enfant semble variée. Continuez à essayer de donner des repas qui contiennent les 3 éléments essentiels (construction, protection, énergie).";
        alertBox.parentElement.style.borderLeftColor = "var(--secondary)";
        alertBox.parentElement.style.backgroundColor = "#fff3e0";
    }
}
