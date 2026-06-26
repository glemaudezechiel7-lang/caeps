<?php
require_once "include/database.php";
$pdo = getDBConnect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];

    // Gestion de l'image uploadée
    $targetDir = __DIR__ . "/images/"; // chemin absolu
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // créer dossier si inexistant
    }
    $fileName = basename($_FILES["image"]["name"]);
    $targetFilePath = "images/" . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $fileName)) {
        $sql = "INSERT INTO produit (nom, description, prix, stock, image) 
                VALUES (:nom, :description, :prix, :stock, :image)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':prix' => $prix,
            ':stock' => $stock,
            ':image' => $targetFilePath
        ]);
        echo "<p style='color:green;'>✅ Produit ajouté avec succès !</p>";
        header("Refresh:2; url=admin_produits.php");
        exit;
    } else {
        echo "<p style='color:red;'>❌ Erreur lors de l'upload de l'image.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Produit</title>
<style>
    body { font-family: Arial; background:#f4f4f4; }
    .container { width:50%; margin:auto; background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px #ccc; }
    h1 { text-align:center; color:#333; }
    label { display:block; margin-top:10px; font-weight:bold; }
    input, textarea { width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px; }
    button { margin-top:15px; padding:10px 20px; background:green; color:white; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#006600; }
    .btn-retour { display:inline-block; margin-top:20px; padding:10px 20px; background:#333; color:white; text-decoration:none; border-radius:4px; }
    .btn-retour:hover { background:#555; }
</style>
</head>
<body>
<div class="container">
    <h1>➕ Ajouter un produit</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Nom :</label>
        <input type="text" name="nom" required>

        <label>Description :</label>
        <textarea name="description"></textarea>

        <label>Prix :</label>
        <input type="number" step="0.01" name="prix" required>

        <label>Stock :</label>
        <input type="number" name="stock" required>

        <label>Image :</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit">💾 Ajouter le produit</button>
    </form>

    <!-- Bouton retour -->
    <a href="admin_produits.php" class="btn-retour">⬅️ Retour à l'administration</a>
</div>
</body>
</html>
