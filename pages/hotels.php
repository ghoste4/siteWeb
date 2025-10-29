<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tous les Hôtels - MyTravelStay</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .page-header {
      background: url('../images/background.jpg') no-repeat center center/cover;
      color: white;
    }
    .header-banner {
      text-align: center;
      padding: 60px 20px 40px;
    }
    .hero-title {
      font-size: 36px;
      margin: 0;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
  </style>
</head>
<body>
  <header class="page-header">
    <div class="header-top">
      <img src="../images/logo.jpg" alt="Logo MyTravelStay" class="site-logo">
      <nav>
        <a href="../index.html">Accueil</a>
        <a href="hotels.php">Hôtels</a>
        <a href="reservations.php">Réservations</a>
        <a href="../compte/profil.php" class="account-link">Mon Compte</a>
      </nav>
    </div>
    <div class="header-banner">
      <h1 class="hero-title">Explorez nos hôtels sélectionnés</h1>
    </div>
  </header>

  <main class="results-container">
    <?php
    $hotels = include('../data/hotels_data.php');
    foreach ($hotels as $hotel): ?>
      <div class="hotel-card" data-price="<?= $hotel['prix'] ?>">
        <img src="../<?= $hotel['image'] ?>" alt="<?= htmlspecialchars($hotel['nom']) ?>">
        <div class="hotel-info">
          <h2><?= htmlspecialchars($hotel['nom']) ?></h2>
          <p><?= htmlspecialchars($hotel['description']) ?></p>
          <p><strong><?= $hotel['prix'] ?> € / nuit</strong></p>
          <p><?= str_repeat('⭐', $hotel['etoiles']) ?></p>
          <a href="details.php?id=<?= $hotel['id'] ?>" class="details-btn">Voir les détails</a>
        </div>
      </div>
    <?php endforeach; ?>
  </main>

  <footer>
    <p>&copy; 2025 MyTravelStay. Tous droits réservés.</p>
  </footer>

  <script src="../script.js"></script>
</body>
</html>
