<?php
session_start();
require_once "../dao/MaterielDAO.php";
require_once "../dao/CategorieDAO.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../login.php");
    exit;
}

$erreur     = "";
$categories = CategorieDAO::getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom            = trim($_POST['nom']);
    $idCategorie    = (int)$_POST['id_categorie'];
    $caracteristique = trim($_POST['caracteristique']);
    $dureeMax       = (int)$_POST['duree_pret_max'];
    $etat           = $_POST['etat'];
    $idProprietaire = $_SESSION['id_utilisateur'];

    if (empty($nom) || $idCategorie <= 0 || $dureeMax <= 0) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } else {
        MaterielDAO::create($nom, $idCategorie, $caracteristique, $dureeMax, $etat, $idProprietaire);
        header("Location: materiel_list.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un matériel - ECO'LOC</title>
</head>
<body>

<nav>
    <a href="profil.php">Mon Profil</a>
    <a href="materiel_list.php">Mon Matériel</a>
    <a href="emprunts_recus.php">Emprunts reçus</a>
    <a href="../logout.php">Déconnexion</a>
</nav>

<div class="carte">
    <h1> Ajouter un matériel</h1>

    <?php if ($erreur): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nom du matériel *</label>
        <input type="text" name="nom" required>

        <label>Catégorie *</label>
        <select name="id_categorie" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat->getId() ?>"><?= htmlspecialchars($cat->getLibelle()) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Caractéristiques</label>
        <textarea name="caracteristique" placeholder="Description, dimensions, poids..."></textarea>

        <label>Durée de prêt maximum (jours) *</label>
        <input type="number" name="duree_pret_max" value="7" min="1" required>

        <label>État du matériel *</label>
        <select name="etat" required>
            <option value="neuf">Neuf</option>
            <option value="bon" selected>Bon état</option>
            <option value="moyen">État correct</option>
            <option value="abime">Abîmé</option>
        </select>

        <input type="submit" value=" Ajouter le matériel">
    </form>

    <br>
    <a href="materiel_list.php">Retour à mon matériel</a>
</div>

</body>
</html>
