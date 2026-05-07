<?php
session_start();
require_once "../dao/MaterielDAO.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../login.php");
    exit;
}

$id       = (int)($_GET['id'] ?? 0);
$materiel = MaterielDAO::getById($id);

// Vérifier que le matériel appartient bien à cet abonné
if (!$materiel || $materiel->getIdProprietaire() !== $_SESSION['id_utilisateur']) {
    echo "Matériel introuvable ou accès refusé.";
    exit;
}

// Supprimer le matériel
MaterielDAO::delete($id);

// Retourner à la liste
header("Location: materiel_list.php");
exit;
