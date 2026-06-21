// app.js
document.addEventListener("DOMContentLoaded", () => {
    const apiUrl = "api/reservations.php";
    const tbody = document.getElementById("reservations-body");

    fetch(apiUrl)
        .then(response => {
            if (!response.ok) throw new Error(`Erreur HTTP ! Statut : ${response.status}`);
            return response.json();
        })
        .then(salles => {
            tbody.innerHTML = ""; // On vide le message de chargement

            if (salles.length === 0) {
                tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;">Aucune salle trouvée.</td></tr>`;
                return;
            }

            salles.forEach(salle => {
                const tr = document.createElement("tr");

                // 1. Colonne Nom (Sécurisé contre les failles XSS)
                const tdNom = document.createElement("td");
                const strong = document.createElement("strong");
                strong.textContent = salle.nom; 
                tdNom.appendChild(strong);

                // 2. Colonne Description (Sécurisé contre les failles XSS)
                const tdDesc = document.createElement("td");
                tdDesc.textContent = salle.description; 

                // 3. Colonne Capacité (Sécurisé contre les failles XSS)
                const tdCapacite = document.createElement("td");
                tdCapacite.textContent = salle.capacite; 

                // 4. Colonne Action (Bouton Supprimer)
                const tdAction = document.createElement("td");
                const btnSupprimer = document.createElement("a");
                btnSupprimer.href = `supprimer.php?id=${salle.id}`;
                btnSupprimer.textContent = "Supprimer";
                btnSupprimer.style.color = "red";
                tdAction.appendChild(btnSupprimer);

                // On assemble la ligne dans le tableau
                tr.appendChild(tdNom);
                tr.appendChild(tdDesc);
                tr.appendChild(tdCapacite);
                tr.appendChild(tdAction);

                tbody.appendChild(tr);
            });
        })
        .catch(error => {
            console.error("Erreur :", error);
            tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:red;">Erreur de chargement des données.</td></tr>`;
        });
});