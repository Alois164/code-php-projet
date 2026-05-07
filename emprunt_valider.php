<?php
session_start();
require_once "../dao/EmpruntDAO.php";
require_once "../dao/MaterielDAO.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../login.php");
    exit;
}

$idDemande = (int)($_GET['id']     ?? 0);
$action    =       $_GET['action'] ?? '';

if ($idDemande <= 0 || !in_array($action, ['accepter', 'refuser'])) {
    echo "Paramètres invalides.";
    exit;
}

if ($action === 'accepter') {
    // Vérifier que le matériel est toujours disponible avant d'accepter
    $demande = EmpruntDAO::getDemandeById($idDemande);

    if ($demande && MaterielDAO::isDisponible($demande['id_materiel'])) {
        // Créer l'emprunt et marquer le matériel comme non disponible
        EmpruntDAO::validerDemande($idDemande);
    } else {
        // Le matériel n'est plus disponible
        session_start();
        $_SESSION['erreur'] = "Ce matériel n'est plus disponible, impossible d'accepter la demande.";
    }
} else {
    // Refuser la demande
    EmpruntDAO::refuserDemande($idDemande);
}

header("Location: emprunts_recus.php");
exit;
