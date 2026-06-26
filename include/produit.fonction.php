<?php
require_once "include/database.php";

/**
 * Ajouter un produit
 */
function ajouterProduit($nom, $description, $prix, $stock, $image) {
    $pdo = getDBConnect();
    $sql = "INSERT INTO produit (nom, description, prix, stock, image) 
            VALUES (:nom, :description, :prix, :stock, :image)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':nom' => $nom,
        ':description' => $description,
        ':prix' => $prix,
        ':stock' => $stock,
        ':image' => $image
    ]);
}

/**
 * Supprimer un produit
 */
function supprimerProduit($id) {
    $pdo = getDBConnect();
    $sql = "DELETE FROM produit WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':id' => $id]);
}

/**
 * Modifier un produit
 */
function modifierProduit($id, $nom, $description, $prix, $stock, $image) {
    $pdo = getDBConnect();
    $sql = "UPDATE produit 
            SET nom = :nom, description = :description, prix = :prix, stock = :stock, image = :image 
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':description' => $description,
        ':prix' => $prix,
        ':stock' => $stock,
        ':image' => $image
    ]);
}

/**
 * Rechercher un produit par nom
 */
function rechercherProduitParNom($nom) {
    $pdo = getDBConnect();
    $sql = "SELECT * FROM produit WHERE nom LIKE :nom";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nom' => "%$nom%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Rechercher un produit par catégorie (si tu ajoutes une colonne categorie)
 */
function rechercherProduitParCategorie($categorie) {
    $pdo = getDBConnect();
    $sql = "SELECT * FROM produit WHERE categorie LIKE :categorie";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':categorie' => "%$categorie%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
