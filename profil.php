<?php
session_start();
require_once "../dao/AbonneDAO.php";

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../login.php");
    exit;
}

$abonne = AbonneDAO::getById($_SESSION['id_utilisateur']);

if (!$abonne) {
    echo "Abonné introuvable.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - ECO'LOC</title>
</head>
<body>

<nav>
    <a href="profil.php">Mon Profil</a>
    <a href="materiel_list.php">Mon Matériel</a>
    <a href="emprunts_recus.php">Emprunts reçus</a>
    <a href="../logout.php">Déconnexion</a>
</nav>

<div class="carte">
    <h1>Mon Profil</h1>

    <p><span class="label">Nom :</span> <?= htmlspecialchars($abonne->getNom()) ?></p>
    <p><span class="label">Prénom :</span> <?= htmlspecialchars($abonne->getPrenom()) ?></p>
    <p><span class="label">Email :</span> <?= htmlspecialchars($abonne->getEmail()) ?></p>
    <p><span class="label">Téléphone :</span> <?= htmlspecialchars($abonne->getTelephone()) ?></p>
    <p><span class="label">Adresse :</span> <?= htmlspecialchars($abonne->getAdresse()) ?></p>
    <p>
        <span class="label">Statut :</span>
        <span class="statut <?= $abonne->getStatut() ?>">
            <?= $abonne->getStatut() === 'valide' ? ' Validé' : ' En attente de validation' ?>
        </span>
    </p>

    <a class="btn" href="profil_edit.php"> Modifier mon profil</a>
</div>

</body>
</html>
