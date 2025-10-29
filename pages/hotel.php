<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nos Hôtels – MyTravelStay</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

  <header class="main-header" style="height: 60vh;">
    <div class="header-top">
      <img src="../images/logo.jpg" alt="MyTravelStay" class="site-logo">
      <nav>
        <a href="../index.html">Accueil</a>
        <a href="hotels.php">Hôtels</a>
        <a href="reservations.php">Mes Réservations</a>
        <a href="../compte/profil.php" class="account-link">Mon Compte</a>
      </nav>
    </div>
    <div class="hero" style="margin-top: auto;">
      <h1 class="hero-title">Explorez nos hôtels de rêve</h1>
      <p class="hero-sub">Des établissements prestigieux pour un séjour inoubliable</p>
    </div>
  </header>

  <section class="results-container">
    <?php
    $hotels = include('../data/hotels_data.php');
    foreach ($hotels as $hotel):
    ?>
      <div class="hotel-card" data-price="<?= $hotel['prix'] ?>">
        <img src="../<?= $hotel['image'] ?>" alt="<?= htmlspecialchars($hotel['nom']) ?>">
        <div class="hotel-info">
          <h2><?= htmlspecialchars($hotel['nom']) ?></h2>
          <p><?= htmlspecialchars($hotel['ville']) ?></p>
          <p>À partir de <strong><?= $hotel['prix'] ?> €/nuit</strong></p>
          <a href="details.php?id=<?= $hotel['id'] ?>" class="details-btn">Voir les détails</a>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <footer>
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>

  <script src="../script.js"></script>
</body>
</html>
