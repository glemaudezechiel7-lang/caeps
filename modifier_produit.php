<?php
require_once "include/database.php";
$pdo = getDBConnect();

// Vérifier l'ID
if (!isset($_GET['id'])) {
    die("❌ Produit non spécifié !");
}
$id = $_GET['id'];

// Charger le produit
$sql = "SELECT * FROM produit WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    die("❌ Produit introuvable !");
}

// Mise à jour
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];

    // Image : garder l'ancienne si aucune nouvelle
    $image = $produit['image'];
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = __DIR__ . "/images/"; // chemin absolu
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // créer dossier si inexistant
        }
        $fileName = basename($_FILES["image"]["name"]);
        $targetFilePath = "images/" . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $fileName)) {
            $image = $targetFilePath;
        }
    }

    $sql = "UPDATE produit 
            SET nom = :nom, description = :description, prix = :prix, stock = :stock, image = :image 
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':description' => $description,
        ':prix' => $prix,
        ':stock' => $stock,
        ':image' => $image
    ]);

    echo "<p style='color:green;'>✅ Produit mis à jour avec succès !</p>";
    header("Refresh:2; url=admin_produits.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Produit</title>
<style>
    body { font-family: Arial; background:#f4f4f4; }
    .container { width:50%; margin:auto; background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px #ccc; }
    h1 { text-align:center; color:#333; }
    label { display:block; margin-top:10px; font-weight:bold; }
    input, textarea { width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px; }
    button { margin-top:15px; padding:10px 20px; background:orange; color:white; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#e69500; }
    img { margin-top:10px; max-width:150px; }
</style>
</head>
<body>
<div class="container">
    <h1>✏️ Modifier le produit</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required>

        <label>Description :</label>
        <textarea name="description"><?= htmlspecialchars($produit['description']) ?></textarea>

        <label>Prix :</label>
        <input type="number" step="0.01" name="prix" value="<?= $produit['prix'] ?>" required>

        <label>Stock :</label>
        <input type="number" name="stock" value="<?= $produit['stock'] ?>" required>

        <label>Image actuelle :</label>
        <img src="<?= $produit['image'] ?>" alt="Image produit">

        <label>Nouvelle image (optionnel) :</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">💾 Enregistrer les modifications</button>
    </form>
</div>
</body>
</html>
