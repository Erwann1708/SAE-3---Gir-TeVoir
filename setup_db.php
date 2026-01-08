<?php
// setup_db.php
require_once 'framework/DAL.php'; 

echo "<h1>Initialisation de la Base de Données</h1>";

try {
    $dal = DAL::get();
    
    // On met les commandes dans un tableau pour les lancer une par une
    $commands = [
        // 1. Nettoyage
        "DROP TABLE IF EXISTS suivi_aide CASCADE",
        "DROP TABLE IF EXISTS aide CASCADE",
        "DROP TABLE IF EXISTS budget CASCADE",
        "DROP TABLE IF EXISTS famille CASCADE",

        // 2. Création des tables
        "CREATE TABLE famille (
            famille_id SERIAL PRIMARY KEY
        )",

        "CREATE TABLE budget (
            budget_id SERIAL PRIMARY KEY,
            famille_id INTEGER NOT NULL REFERENCES famille(famille_id)
        )",

        "CREATE TABLE aide (
            aide_id SERIAL PRIMARY KEY,
            budget_id INTEGER NOT NULL REFERENCES budget(budget_id), 
            nom VARCHAR(100),
            description TEXT,
            montant NUMERIC(10,2) DEFAULT 0
        )",

        "CREATE TABLE suivi_aide (
            aide_id INTEGER NOT NULL REFERENCES aide(aide_id),
            famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
            fichier_ajoute BOOLEAN NOT NULL DEFAULT FALSE,
            statut TEXT NOT NULL CHECK (statut IN ('EN_COURS', 'TERMINE')),
            PRIMARY KEY (aide_id, famille_id)
        )",

        // 3. Insertion obligatoire
        "INSERT INTO famille (famille_id) VALUES (1)"
    ];

    // On boucle pour exécuter chaque commande séparément
    foreach ($commands as $sql) {
        $dal->prepare($sql)->execute();
        echo "Exécution OK : " . substr($sql, 0, 30) . "...<br>";
    }
    
    echo "<br><hr>";
    echo "<p style='color:green; font-weight:bold; font-size:1.2em;'>✅ Succès total ! Tables créées.</p>";
    echo "<p>👉 <a href='controler/aides.ctrl.php'>Aller voir mes aides</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red; font-weight:bold;'>❌ Erreur SQL : " . $e->getMessage() . "</p>";
}
?>