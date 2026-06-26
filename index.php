<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> CENTRE D'ÉQUIPEMENT & PRODUITS DE SANTÉ</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="pcss/styleindex.css">
</head>
<style>
.cenntrep{
  text-align: center;
}
.banner-content{
  text-align: center;
}
.navbar {
  
  background: linear-gradient(135deg, #218838, #abb4ae);
}</style>
<body>

<?php
include "include/database.php";
include "shared\header.php";

?>
<!-- Bootstrap CSS et JS nécessaires -->




<section class="c">

<div id="carouselExampleAutoplaying" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2000">
  <div class="carousel-inner">
    
    
    <div class="carousel-item active">
      <img src="image/apynora.jpeg " class="d-block w-100 vh-100 object-fit-cover" alt="apynora">
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="image/alpalide.jpeg" class="d-block w-100 vh-100 object-fit-cover" alt="alpalide">
    </div>

     <div class="carousel-item">
      <img src="image/amocyline.jpeg" class="d-block w-100 vh-100 object-fit-cover" alt="COMPLET HOME">
    </div>
  </div>
  <br>
 <br>
 <br>
  <!-- Contrôles -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduits" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselProduits" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
</section>
<?php

getDBConnect();
?>

  <!-- Section avec deux carousels côte à côte -->

  <!-- Texte à gauche et image fixe plus large à droite -->
  <div class="row align-items-center" id="maj">
    <!-- Texte de bienvenue -->
    <div class="col-md-5 fade-in">
      <h1 class="fw-bold text-success">
       BIENVENUE DANS LE CENTRE D'ÉQUIPEMENT & PRODUITS DE SANTÉ
      </h1>
      <p class="lead">
        Profitez de nos promotions exclusives sur les produits médicaux et de bien-être.
      </p>
      <p>🎁 20% de rabais et des cadeaux chaque semaine pour nos clients fidèles.</p>
      <p>
        Nous vous proposons une large gamme de médicaments certifiés, sûrs et efficaces, 
        sélectionnés auprès de laboratoires reconnus.
      </p>
      <p>
        Que ce soit pour renforcer votre immunité, soulager vos douleurs ou améliorer 
        votre bien-être quotidien, nous vous accompagnons avec des solutions fiables.
      </p >
      <div class="cenntrep">
      <a href="produit.html" class="btn btn-success btn-lg mt-3" class="centrep">Découvrir nos produits</a>
      </div>
    </div> 
    

    <!-- Image fixe plus large -->
    <div class="col-md-7 text-center fade-in" class="pa">
      <br>
      <img src="image/ecran2.jpeg" class="img-fluid rounded shadow" alt="Image fixe">
    </div>
  </div>
</section>

<br>
<br>




 <section class="centrep text-start">
  <div class="banner-content">
    <h2 class="fw-bold text-success">NOUVEAUTÉS | PROMOTIONS</h2>
    <p class="text-muted">Produits de santé sélectionnés pour votre bien-être, avec des réductions exclusives.</p>
  </div>
</section>

<main class="container my-5">
  <div class="row g-3">
  
    <!-- Produit 1 -->
    <div class="col-12 col-sm-6 col-md-3">
      <div class="card h-100 shadow-sm rounded product-card">
        <img src="image/gengoblen.jpeg" class="card-img-top" alt="Oral-B IO Kids">
        <div class="card-body text-center">
          <h6 class="card-title fw-bold">GENGLOBEN</h6>
          <p class="card-text"><del class="text-muted">100 HT</del> <span class="text-success fw-bold">3 pour 200 HT</span></p>
          <div class="d-flex justify-content-center gap-2">
            <button class="btn btn-success btn-sm add-to-cart" data-name="GENGLOBEN" data-price="100">Ajouter</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Produit 2 -->
    <div class="col-12 col-sm-6 col-md-3">
      <div class="card h-100 shadow-sm rounded product-card">
        <img src="image/diclifenac.jpeg" class="card-img-top" alt="DICLIFENAC">
        <div class="card-body text-center">
          <h6 class="card-title fw-bold"> Diclofenac</h6>
          <p class="card-text text-success fw-bold">Caise: 5 200 HT</p>
          <div class="d-flex justify-content-center gap-2">

            <button class="btn btn-success btn-sm add-to-cart" data-name="DICLIFENAC" data-price="5200">Ajouter</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Produit 3 -->
    <div class="col-12 col-sm-6 col-md-3">
      <div class="card h-100 shadow-sm rounded product-card">
        <img src="image/iceblue.jpeg" class="card-img-top" alt="Apaisyl Lotion">
        <div class="card-body text-center">
          <h6 class="card-title fw-bold">ICe bleux</h6>
          <p class="card-text"><del class="text-muted">180 HT </del> <span class="text-success fw-bold">100 HT  (-20%)</span></p>
          <p class="small text-muted">100% efficace  agit en 5 min </p>
          <div class="d-flex justify-content-center gap-2">

            <button class="btn btn-success btn-sm add-to-cart" data-name="Ice blue" data-price="100">Ajouter</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
      <div class="card h-100 shadow-sm rounded product-card">
        <img src="image/quitte suture.jpeg" class="card-img-top" alt="Apaisyl Lotion">
        <div class="card-body text-center">
          <h6 class="card-title fw-bold">Quite Structure</h6>
          <p class="card-text"><del class="text-muted">1000 HT </del> <span class="text-success fw-bold">800 HT  (-20%)</span></p>
        
          <div class="d-flex justify-content-center gap-2">

            <button class="btn btn-success btn-sm add-to-cart" data-name="Quite Structure" data-price="800">Ajouter</button>
          </div>
        </div>
      </div>
    </div>

    

  </div>
</main>



   
  
<?php
  include "shared/footer.php";
  ?>
  
  

  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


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


  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>