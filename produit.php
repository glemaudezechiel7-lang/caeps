<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produits - C.E.P.S</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="pcss/styleindex.css">
</head>
<style>
  .navbar {

    background: linear-gradient(135deg, #218838, #abb4ae);
  }
  .banner-content{
    text-align: center;
  }
</style>

<body>
  <?php

include "shared\header.php";
?>














 



  <!-- PRODUITS -->
  <main class="container ">

    
  <div class="banner-content">
    <h2 class="fw-bold text-success">ANALGESTIQUES(DOULEUR)</h2>

  </div>
    <section id="categorie4">
      <div class="row">
        <!-- Exemple de produit -->
        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/coton_sterile.jpeg" class="card-img-top" alt="Naproxene">
            <div class="card-body text-center">
              <h5 class="card-title">Naproxene 250- 500mg</h5>
              <p><strong>Effets principaux: </strong> Douleur, inflamation</p>
              <p class="card-text"><strong>Prix :</strong> 80$</p>
              <button class="btn btn-primary add-to-cart" data-name="Naproxene" data-price="80">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/glucometre.jpeg" class="card-img-top" alt="Diclifenac(Voltarene)">
            <div class="card-body text-center">
              <h5 class="card-title">Diclifenac</h5>
              <p><strong>effets principaux: </strong>Douleur articulaire </p>
              <p class="card-text"> <strong>Prix : </strong>50 $ HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Diclifenac(Voltarene)" data-price="50">Ajouter au
                panier</button>
            </div>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/metfomin.jpeg" class="card-img-top" alt="Ketoprofene">
            <div class="card-body text-center">
              <h5 class="card-title">Ketoprofene 100mg</h5>
              <p><strong>Effets principaux: </strong> Douleur musculaire </p>
              <p class="card-text"> <b> Prix</b> : 160  $ HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Ketoprofene" data-price="160">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/keteconazole.jpeg" class="card-img-top" alt="oxycodone">
            <div class="card-body text-center">
              <h5 class="card-title">oxycodone</h5>
              <p>  <strong>Effets principaux: </strong> Douleur</p>
              <p class="card-text"> <strong>Prix :</strong> 90  $HT </p>
              
              <button class="btn btn-primary add-to-cart" data-name="oxycodone" data-price="90">Ajouter au
                panier</button>
            </div>
          </div>
        </div>
        <div class="text-center">
            <button > <a href="galerie.php#categorie4">Voir plus</a></button>
          </div>
    </section>

  <div class="banner-content">
    <h2 class="fw-bold text-success">NOUVEAUTÉS | PROMOTIONS</h2>

  </div>
    <section id="categorie2">
      <div class="row">
        <!-- Exemple de produit -->
        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/coton_sterile.jpeg" class="card-img-top" alt="Coton stérile">
            <div class="card-body text-center">
              <h5 class="card-title">Coton Stérile</h5>
              <p class="card-text">Prix : 5€</p>
              <button class="btn btn-primary add-to-cart" data-name="Coton Stérile" data-price="5">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/glucometre.jpeg" class="card-img-top" alt="Glucomètre">
            <div class="card-body text-center">
              <h5 class="card-title">Glucomètre</h5>
              <p class="card-text">Prix : 25€</p>
              <button class="btn btn-primary add-to-cart" data-name="Glucomètre" data-price="25">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/metfomin.jpeg" class="card-img-top" alt="METFORMM">
            <div class="card-body text-center">
              <h5 class="card-title">Meltofromin co 850mg</h5>
              <p class="card-text">Prix : 100 HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Metformin" data-price="100">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/keteconazole.jpeg" class="card-img-top" alt="keteconazol">
            <div class="card-body text-center">
              <h5 class="card-title">Ketoconazol</h5>
              <p class="card-text">Prix : 80 HT </p>
              <p class="card-text">3 pour 200 HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Ketoconazol" data-price="80">Ajouter au
                panier</button>
            </div>
          </div>
        </div>
         <div class="text-center">
            <button > <a href="galerie.php#categorie2">Voir plus</a></button>
          </div>
    </section>
  
  <div class="banner-content">
    <h2 class="fw-bold text-success">NOUVEAUTÉS | PROMOTIONS</h2>

  </div>
    <section id="categorie3">
      <div class="row">
        <!-- Exemple de produit -->
        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/coton_sterile.jpeg" class="card-img-top" alt="Coton stérile">
            <div class="card-body text-center">
              <h5 class="card-title">Coton Stérile</h5>
              <p class="card-text">Prix : 5€</p>
              <button class="btn btn-primary add-to-cart" data-name="Coton Stérile" data-price="5">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/glucometre.jpeg" class="card-img-top" alt="Glucomètre">
            <div class="card-body text-center">
              <h5 class="card-title">Glucomètre</h5>
              <p class="card-text">Prix : 25€</p>
              <button class="btn btn-primary add-to-cart" data-name="Glucomètre" data-price="25">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/metfomin.jpeg" class="card-img-top" alt="METFORMM">
            <div class="card-body text-center">
              <h5 class="card-title">Meltofromin co 850mg</h5>
              <p class="card-text">Prix : 100 HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Metformin" data-price="100">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/keteconazole.jpeg" class="card-img-top" alt="keteconazol">
            <div class="card-body text-center">
              <h5 class="card-title">Ketoconazol</h5>
              <p class="card-text">Prix : 80 HT </p>
              <p class="card-text">3 pour 200 HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Ketoconazol" data-price="80">Ajouter au
                panier</button>
            </div>
          </div>
        </div>
         <div class="text-center">
            <button > <a href="galerie.php#categorie3">Voir plus</a></button>
          </div>
    </section>
    
  <div class="banner-content">
    <h2 class="fw-bold text-success">NOUVEAUTÉS | PROMOTIONS</h2>

  </div>
    <section id="categorie1">
      <div class="row">
        <!-- Exemple de produit -->
        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/coton_sterile.jpeg" class="card-img-top" alt="Coton stérile">
            <div class="card-body text-center">
              <h5 class="card-title">Coton Stérile</h5>
              <p class="card-text">Prix : 5€</p>
              <button class="btn btn-primary add-to-cart" data-name="Coton Stérile" data-price="5">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/glucometre.jpeg" class="card-img-top" alt="Glucomètre">
            <div class="card-body text-center">
              <h5 class="card-title">Glucomètre</h5>
              <p class="card-text">Prix : 25€</p>
              <button class="btn btn-primary add-to-cart" data-name="Glucomètre" data-price="25">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/metfomin.jpeg" class="card-img-top" alt="METFORMM">
            <div class="card-body text-center">
              <h5 class="card-title">Meltofromin co 850mg</h5>
              <p class="card-text">Prix : 100 HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Metformin" data-price="100">Ajouter au
                panier</button>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="image/keteconazole.jpeg" class="card-img-top" alt="keteconazol">
            <div class="card-body text-center">
              <h5 class="card-title">Ketoconazol</h5>
              <p class="card-text">Prix : 80 HT </p>
              <p class="card-text">3 pour 200 HT </p>
              <button class="btn btn-primary add-to-cart" data-name="Ketoconazol" data-price="80">Ajouter au
                panier</button>
            </div>
          </div>
        </div>
         <div class="text-center">
            <button  > <a href="galerie.php#categorie1">Voir plus</a></button>
          </div>
    </section>

    <!-- Tu peux continuer à ajouter autant de produits que tu veux -->
    </div>

    <section class="avis-sections">
      <h3 class="mt-4 ">Avis clients</h3>
      <div class="card mb-2">
        <div class="card-body  ">
          <p><strong>ezechiel</strong> ⭐⭐⭐⭐</p>
          <p>bon Medicament</p>
        </div>
      </div>
      <div class="card mb-2">
        <div class="card-body">
          <p><strong>jugens</strong> ⭐⭐⭐⭐⭐</p>
          <p>MEILLEUR PRODUITS</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <p><strong>Rigodon</strong> ⭐⭐⭐</p>
          <p>tres bon medicament a bon prix</p>
        </div>
      </div>


  </main>




  <!-- FOOTER -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<?php
  include "shared/footer.php";
  ?>
  <script>
    // ✅ Mettre à jour le compteur dans la navbar
    function updateCartCount() {
      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      let count = cart.reduce((sum, item) => sum + item.quantity, 0);
      let badge = document.getElementById('cart-count');
      if (badge) {
        badge.textContent = count;
      }
    }

    // ✅ Ajouter au panier depuis la page produit
    document.querySelectorAll('.add-to-cart').forEach(button => {
      button.addEventListener('click', () => {
        let name = button.getAttribute('data-name');
        let price = parseFloat(button.getAttribute('data-price'));
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        let existingItem = cart.find(item => item.name === name);
        if (existingItem) {
          existingItem.quantity += 1; // Incrémente la quantité
        } else {
          cart.push({ name: name, price: price, quantity: 1 });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount(); // ✅ mise à jour du badge
        alert(name + " ajouté au panier !");
      });
    });

    // ✅ Initialiser le compteur au chargement de la page
    updateCartCount();
  </script>


  <!-- Bootstrap JS nécessaire pour le menu responsive -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>