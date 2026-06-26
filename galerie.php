<?php
require_once "include/database.php";
$pdo = getDBConnect();

// Récupérer tous les produits
$sql = "SELECT * FROM produit ORDER BY id DESC";
$stmt = $pdo->query($sql);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Galerie Produits</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="pcss/styleindex.css">
</head>
<body>

<?php include "shared/header.php"; ?>

<main class="container text-center">
  <section id="categorie1">
    <div class="banner-content">
      <h2 class="fw-bold text-success">Nos Produits</h2>
      <div class="row">
        <?php foreach ($produits as $p): ?>
          <div class="col-md-3 mb-4">
            <div class="card">
              <img src="<?= htmlspecialchars($p['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nom']) ?>">
              <div class="card-body text-center">
                <h5 class="card-title"><?= htmlspecialchars($p['nom']) ?></h5>
                <p><strong>Description :</strong> <?= htmlspecialchars($p['description']) ?></p>
                <p class="card-text"><strong>Prix :</strong> <?= $p['prix'] ?> $HT</p>
                <button class="btn btn-primary add-to-cart"
                        data-name="<?= htmlspecialchars($p['nom']) ?>"
                        data-price="<?= $p['prix'] ?>">
                  Ajouter au panier
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php include "shared/footer.php"; ?>

<script>
// ✅ Mettre à jour le compteur dans la navbar
function updateCartCount() {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  let count = cart.reduce((sum, item) => sum + item.quantity, 0);
  let badge = document.getElementById('cart-count');
  if (badge) badge.textContent = count;
}

// ✅ Ajouter au panier depuis la galerie
document.querySelectorAll('.add-to-cart').forEach(button => {
  button.addEventListener('click', () => {
    let name = button.getAttribute('data-name');
    let price = parseFloat(button.getAttribute('data-price'));
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    let existingItem = cart.find(item => item.name === name);
    if (existingItem) {
      existingItem.quantity += 1;
    } else {
      cart.push({ name: name, price: price, quantity: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    alert(name + " ajouté au panier !");
  });
});

// ✅ Initialiser le compteur au chargement
updateCartCount();
</script>
</body>
</html>
