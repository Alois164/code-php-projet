<?php
session_start();
require_once "../dao/AbonneDAO.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../login.php");
    exit;
}

$id     = $_SESSION['id_utilisateur'];
$abonne = AbonneDAO::getById($id);
$erreur  = "";
$succes  = "";

// Traitement du formulaire quand on clique sur "Enregistrer"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom']);
    $prenom    = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $adresse   = trim($_POST['adresse']);

    // Vérification simple : les champs ne doivent pas être vides
    if (empty($nom) || empty($prenom)) {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        AbonneDAO::update($id, $nom, $prenom, $telephone, $adresse);
        $succes = "Profil mis à jour avec succès !";
        // Recharger les infos
        $abonne = AbonneDAO::getById($id);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier mon profil - ECO'LOC</title>
</head>
<body>

<nav>
    <a href="profil.php">Mon Profil</a>
    <a href="materiel_list.php">Mon Matériel</a>
    <a href="emprunts_recus.php">Emprunts reçus</a>
    <a href="../logout.php">Déconnexion</a>
</nav>

<div class="carte">
    <h1> Modifier mon profil</h1>

    <?php if ($erreur): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p class="succes"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($abonne->getNom()) ?>" required>

        <label>Prénom</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($abonne->getPrenom()) ?>" required>

        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?= htmlspecialchars($abonne->getTelephone()) ?>">

        <label>Adresse</label>
        <input type="text" name="adresse" value="<?= htmlspecialchars($abonne->getAdresse()) ?>">

        <input type="submit" value=" Enregistrer">
    </form>

    <br>
    <a href="profil.php">← Retour au profil</a>
</div>

</body>
</html>
