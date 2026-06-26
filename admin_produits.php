<?php
require_once "include/database.php";
$pdo = getDBConnect();

// Suppression produit
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM produit WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $message = "✅ Produit supprimé avec succès !";
}

// Recherche produit
$search = "";
if (!empty($_POST['search'])) {
    $search = trim($_POST['search']);
    $sql = "SELECT * FROM produit WHERE nom LIKE :search OR description LIKE :search";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':search' => "%$search%"]);
} else {
    $sql = "SELECT * FROM produit";
    $stmt = $pdo->query($sql);
}
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Administration Produits</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background:#f8f9fa; }
    header { background:#343a40; color:white; padding:15px; text-align:center; font-size:24px; }
    .nav-link { color:white !important; font-weight:bold; }
    .nav-link:hover { text-decoration:underline; }
    .table img { max-width:70px; border-radius:6px; }
</style>
</head>
<body>
<header>📦 Administration des Produits</header>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dashboard</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="admin_produits.php">Produits</a></li>
        <li class="nav-item"><a class="nav-link" href="ajouter_produit.php">Ajouter</a></li>
        <li class="nav-item"><a class="nav-link" href="commandes.php">Commandes</a></li>
        <li class="nav-item"><a class="nav-link" href="utilisateurs.php">Utilisateurs</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <?php if (!empty($message)) echo "<div class='alert alert-success text-center'>$message</div>"; ?>

    <!-- Recherche + bouton ajout -->
    <div class="d-flex justify-content-between mb-3">
        <form method="POST" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="🔍 Rechercher un produit..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-outline-primary">Rechercher</button>
        </form>
        <a href="ajouter_produit.php" class="btn btn-success">➕ Ajouter un produit</a>
    </div>

    <!-- Tableau produits -->
    <div class="table-responsive shadow">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['nom']) ?></td>
                    <td><?= htmlspecialchars($p['description']) ?></td>
                    <td><span class="badge bg-info"><?= $p['prix'] ?> €</span></td>
                    <td><span class="badge bg-secondary"><?= $p['stock'] ?></span></td>
                    <td><img src="<?= $p['image'] ?>" alt="Produit"></td>
                    <td>
                        <a href="modifier_produit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">✏️ Modifier</a>
                        <a href="admin_produits.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">🗑 Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Formulaire ajout produit -->
    <div class="card mt-5 shadow">
        <div class="card-header bg-success text-white">➕ Ajouter un produit</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Nom :</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description :</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prix :</label>
                    <input type="number" step="0.01" name="prix" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stock :</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image :</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-success">💾 Ajouter le produit</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
