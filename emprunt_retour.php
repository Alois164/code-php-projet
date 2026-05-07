<?php
session_start();
require_once "../dao/EmpruntDAO.php";
require_once "../dao/MaterielDAO.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../login.php");
    exit;
}

$idEmprunt = (int)($_GET['id'] ?? 0);

if ($idEmprunt <= 0) {
    echo "Emprunt introuvable.";
    exit;
}

// Récupérer l'emprunt
$emprunt = EmpruntDAO::getById($idEmprunt);

if (!$emprunt) {
    echo "Emprunt introuvable.";
    exit;
}

// Vérifier que le matériel appartient bien à l'abonné connecté
$materiel = MaterielDAO::getById($emprunt->getIdMateriel());

if (!$materiel || $materiel->getIdProprietaire() !== $_SESSION['id_utilisateur']) {
    echo "Accès refusé.";
    exit;
}

// Valider le retour : mettre le statut à "termine" et remettre le matériel disponible
EmpruntDAO::validerRetour($idEmprunt, $emprunt->getIdMateriel());

header("Location: emprunts_recus.php");
exit;
