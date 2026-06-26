<!DOCTYPE html>
<html lang="fr">
    <style>
        header{
             background: linear-gradient(135deg, #abb4ae, #218838);
        }
    </style>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panier - C.E.P.S</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="pcss/styleindex.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<style>.navbar {
  
  background: linear-gradient(135deg, #218838, #abb4ae);
}</style>
<body>

  <?php

include "C:\wamp64\www\unitech\central.c.e.p.s\shared\header.php";
?>

 <main class="container my-5">
  <div class="panier-container">
    <h1>🛒 Mon Panier</h1>
    <p><a href="produit.html" class="btn btn-secondary">← Retour aux produits</a></p>
  </div>
<div class="table-responsive">
  <table class="table table-bordered text-center">
    <thead>
      <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Prix ($ HT)</th>
        <th>Total ligne</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="cart-items"></tbody>
  </table>
</div>

  <h3>Grand Total : <span id="cart-total">0</span> $</h3>

  <div class="mt-3">
    <button class="btn btn-danger" id="clear-cart">Vider le panier</button>
    <button class="btn btn-success" id="checkout">Passer commande</button>
  </div>
</main>
<?php
  include "shared/footer.php";
  ?>

<script>
  // ✅ Ajouter un produit au panier
  function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let existingItem = cart.find(item => item.name === name);

    if (existingItem) {
      existingItem.quantity += 1; // Incrémente la quantité
    } else {
      cart.push({ name: name, price: parseFloat(price), quantity: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartCount(); // ✅ mise à jour du badge
  }

  // ✅ Afficher le panier
  function renderCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let cartItems = document.getElementById('cart-items');
    let total = 0;
    cartItems.innerHTML = "";

    cart.forEach((item, index) => {
      let lineTotal = item.price * item.quantity;
      total += lineTotal;
      cartItems.innerHTML += `
        <tr>
          <td>${item.name}</td>
          <td>${item.quantity}</td>
          <td>$${item.price}</td>
          <td>$${lineTotal.toFixed(2)}</td>
          <td><button class="btn btn-sm btn-danger" onclick="removeItem(${index})">Supprimer</button></td>
        </tr>
      `;
    });

    document.getElementById('cart-total').textContent = total.toFixed(2);
    updateCartCount(); // ✅ mise à jour du badge
  }

  // ✅ Supprimer un produit
  function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartCount(); // ✅ mise à jour du badge
  }

  // ✅ Mettre à jour le compteur dans la navbar
  function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let count = cart.reduce((sum, item) => sum + item.quantity, 0);
    let badge = document.getElementById('cart-count');
    if (badge) {
      badge.textContent = count;
    }
  }

  // ✅ Passer commande via WhatsApp
  document.getElementById('checkout').addEventListener('click', () => {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
      alert("Votre panier est vide !");
      return;
    }

    let now = new Date();
    let dateTime = now.toLocaleString("fr-FR");

    let message = "Bonjour, je souhaite passer commande :\n\n";
    cart.forEach(item => {
      message += `- ${item.name} (x${item.quantity}) : $${item.price} chacun, Total ligne : $${(item.price * item.quantity).toFixed(2)}\n`;
    });
    message += `\nGrand Total : $${document.getElementById('cart-total').textContent}`;
    message += `\n📅 Date et heure : ${dateTime}`;

    // ✅ Numéro WhatsApp de l'entreprise
    let phoneNumber = "50941103602"; // Mets ton numéro ici sans + ni espaces

    let url = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
    window.open(url, "_blank");

    // Confirmation visuelle
    let confirmation = document.createElement("div");
    confirmation.textContent = "✅ Commande envoyée sur WhatsApp !";
    confirmation.style.backgroundColor = "#28a745";
    confirmation.style.color = "white";
    confirmation.style.padding = "10px";
    confirmation.style.marginTop = "15px";
    confirmation.style.borderRadius = "8px";
    confirmation.style.textAlign = "center";
    document.body.appendChild(confirmation);

    setTimeout(() => confirmation.remove(), 5000);

    localStorage.removeItem('cart');
    renderCart();
    updateCartCount(); // ✅ remise à zéro du badge
  });

  // ✅ Vider le panier
  document.getElementById('clear-cart').addEventListener('click', () => {
    localStorage.removeItem('cart');
    renderCart();
    updateCartCount(); // ✅ remise à zéro du badge
  });

  // Initialisation au chargement
  renderCart();
  updateCartCount();
</script>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
