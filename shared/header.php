


<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
      <!-- Logo et titre -->
      <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
        <img src="image/logo_ces.jpeg" alt="Logo ceps" width="65" height="65" class="me-2 rounded-circle">
        <!-- Texte court sur petit écran, texte long sur grand écran -->
        <h4 class="mb-0 d-lg-none">CEPS</h4>
        <h4 class="mb-0 d-none d-lg-block">CENTRE D'ÉQUIPEMENT & PRODUITS DE SANTÉ</h4>
      </a>

      <!-- Bouton hamburger -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu déroulant -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Croix visible uniquement sur petit écran -->
        <div class="d-lg-none text-end">
          <button type="button" class="btn-close text-reset my-2" 
                  data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Fermer"></button>
        </div>

        <!-- Barre de recherche centrée -->
        <form class="d-flex mx-auto my-2 w-75" action="https://www.google.com/search" method="get" target="_blank">
          <input class="form-control me-2" type="search" name="q" placeholder="Rechercher sur Google..." aria-label="Search">
          <button class="btn btn-success" type="submit">Rechercher</button>
        </form>

        <!-- Liens alignés à droite -->
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link active" href="index.php"><h5>Accueil</h5></a></li>
          <li class="nav-item"> <a class="nav-link " href="produit.php"><h5>Produit</h5></a>
</li>
          <li class="nav-item"><a class="nav-link " href="apropos.php"><h5>Apropos</h5></a></li>
          
          <li class="nav-item">
            <a class="nav-link position-relative" href="panier.php">
              <i class="bi bi-cart-fill fs-5"></i>
              <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                1
              </span>
            </a>
        
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
