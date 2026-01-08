<?php
require_once(__DIR__ . '/../framework/DAL.php'); 

try {
    echo "<h1>Test de connexion Laragon <-> PostgreSQL</h1>";
    
    // 1. Tenter la connexion
    $dal = DAL::get();
    echo "<p style='color:green'>✅ Connexion au DAL réussie !</p>";
    
    // 2. Tenter une requête simple
    $stmt = $dal->prepare("SELECT version()");
    $stmt->execute();
    $version = $stmt->fetch();
    
    echo "<p style='color:green'>✅ Requête SQL réussie !</p>";
    echo "<p>Version de PostgreSQL : " . $version['version'] . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur : " . $e->getMessage() . "</p>";
}
?>