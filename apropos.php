<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> CENTRE D'ÉQUIPEMENT & PRODUITS DE SANTÉ</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="pcss/styleindex.css">
</head>
<style>.navbar {
  
  background: linear-gradient(135deg, #218838, #abb4ae);
}</style>
<body>
<?php

include "shared\header.php";
?>
<main  class="align-items-center m-pt-10">

      <h2>Entreprise engagée dans le renforcement du système médical haïtien à travers la fourniture d'équipements fiables et   medicamnets durables adaptés aux besoins du terrain.</h2>
   
    

                <h3>Qui sommes-nous ?</h3>
                <p>C.E.P.S (Centre d'Équipement  Produit de Santé) est une entreprise haïtienne spécialisée dans la distribution d'équipements et de medicaments  médicales.</p>
                <p> Fondée avec la mission de renforcer le système médical haïtien, nous nous engageons à fournir des équipements et medicament fiables, durables et adaptés aux besoins spécifiques du terrain.</p>
                <p>Notre expertise nous permet de répondre aux besoins variés des professionnels de santé, des établissements médicaux et des particuliers à travers Haïti.</p>

                <h3 >Notre Mission</h3>
                <p>Améliorer l'accès aux soins de santé en facilitant l'acquisition de matériels  médicaux  et medicament de qualité pour tous les acteurs du secteur médical en Haïti.</p>

                <h3>Notre Vision</h3>
                <p>Être le leader national en matière de distribution d'équipements médicaux  et medicament  en Haïti.</p>

                <h3 >Nos Valeurs</h3>
                <ul>
                    <li><strong>Engagement :</strong> Nous nous engageons envers la santé de la population haïtienne et l'amélioration du système médical national.</li>
                    <li><strong>Fiabilité :</strong> Nous garantissons la qualité et la durabilité de tous nos produits.</li>
                    <li><strong>Qualité :</strong> Nous sélectionnons rigoureusement nos produits pour assurer leur conformité.</li>
                    <li><strong>Proximité :</strong> Nous maintenons une relation de confiance et de proximité avec nos clients pour mieux comprendre et répondre à leurs besoins.</li>
                </ul>
            </article>
        </section>
</main>




<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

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



  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>