<?php
$id = $_GET['id'] ?? null;
$hotels = include('../data/hotels_data.php');
$hotel = null;
foreach ($hotels as $h) {
  if ($h['id'] == $id) {
    $hotel = $h;
    break;
  }
}
if (!$hotel) {
  echo "<p>Hôtel introuvable.</p>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Réservation - <?= htmlspecialchars($hotel['nom']) ?></title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <header class="main-header" style="height: 50vh;">
    <div class="header-top">
      <img src="../images/logo.jpg" alt="MyTravelStay" class="site-logo">
      <nav>
        <a href="../index.html">Accueil</a>
        <a href="hotels.php">Hôtels</a>
        <a href="reservations.php">Mes Réservations</a>
        <a href="../compte/profil.php" class="account-link">Mon Compte</a>
      </nav>
    </div>
    <div class="hero">
      <h1 class="hero-title">Réserver : <?= htmlspecialchars($hotel['nom']) ?></h1>
      <p class="hero-sub"><?= htmlspecialchars($hotel['ville']) ?> – <?= $hotel['prix'] ?> €/nuit</p>
    </div>
  </header>

  <main style="max-width: 700px; margin: 40px auto;">
    <form action="confirmation.php" method="POST" class="search-form">
      <input type="hidden" name="hotel_id" value="<?= $hotel['id'] ?>">

      <label for="nom">Nom complet</label>
      <input type="text" id="nom" name="nom" placeholder="Votre nom complet" required>

      <label for="email">Adresse e-mail</label>
      <input type="email" id="email" name="email" placeholder="exemple@mail.com" required>

      <label for="checkin">Date d'arrivée</label>
      <input type="date" id="checkin" name="checkin" required>

      <label for="checkout">Date de départ</label>
      <input type="date" id="checkout" name="checkout" required>

      <label for="guests">Nombre de personnes</label>
      <input type="number" id="guests" name="guests" min="1" value="1" required>

      <button type="submit">Confirmer la réservation</button>
    </form>
  </main>

  <footer>
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>

  <script src="../script.js"></script>
</body>
</html>
