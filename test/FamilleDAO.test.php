<?php
require_once __DIR__ . '/../model/Utilisateur.class.php';
require_once __DIR__ . '/../model/Famille.class.php';
require_once __DIR__ . '/../model/FamilleDAO.php';
require_once __DIR__ . '/../model/Role.enum.php';
require_once __DIR__ . '/../framework/DAL.php';

$admin = new Utilisateur("Dupont", "Jean", "jean@dupont.fr", "secret");
$famille = new Famille($admin, "Famille Test");

$familleDAO = new FamilleDAO();

//Insertion dans la BD
$result = $familleDAO->save($famille);

if ($result && $famille->getId() > 0) {
    echo "OK : La famille est créée dans la BD. ID:" . $famille->getId() . "!= -1 \n";
} else {
    echo "ECHEC : La famille n'a pas été créé\n";
}


//Modification dans la BD
/*
$famille = $familleDAO->findById(1);
$famille->setNom("Famille Modifiée");

$result = $familleDAO->update($famille);

echo $result
    ? "UPDATE OK\n"
    : "UPDATE FAILED\n";
*/