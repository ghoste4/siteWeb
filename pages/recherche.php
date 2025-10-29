<?php
$hotels = include('../data/hotels_data.php');

$destination = $_GET['destination'] ?? '';
$checkin = $_GET['checkin'] ?? '';
$checkout = $_GET['checkout'] ?? '';
$guests = (int) ($_GET['guests'] ?? 1);
$tri = $_GET['tri'] ?? '';

// Filtrer par destination
$results = array_filter($hotels, function($hotel) use ($destination) {
  return stripos($hotel['ville'], $destination) !== false;
});

// Trier par prix
if ($tri === 'asc') {
  usort($results, fn($a, $b) => $a['prix'] <=> $b['prix']);
} elseif ($tri === 'desc') {
  usort($results, fn($a, $b) => $b['prix'] <=> $a['prix']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultats de recherche</title>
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
      <h1 class="hero-title">Résultats pour "<?= htmlspecialchars($destination) ?>"</h1>
      <p class="hero-sub">Du <?= htmlspecialchars($checkin) ?> au <?= htmlspecialchars($checkout) ?> pour <?= $guests ?> personne(s)</p>
    </div>
  </header>

  <!-- Formulaire de tri -->
  <form method="GET" style="max-width: 1200px; margin: 20px auto; padding: 0 20px;">
    <input type="hidden" name="destination" value="<?= htmlspecialchars($destination) ?>">
    <input type="hidden" name="checkin" value="<?= htmlspecialchars($checkin) ?>">
    <input type="hidden" name="checkout" value="<?= htmlspecialchars($checkout) ?>">
    <input type="hidden" name="guests" value="<?= htmlspecialchars($guests) ?>">

    <label for="sort-select"><strong>Trier par prix :</strong></label>
    <select id="sort-select" name="tri" onchange="this.form.submit()">
      <option value="asc" <?= $tri === 'asc' ? 'selected' : '' ?>>Prix croissant</option>
      <option value="desc" <?= $tri === 'desc' ? 'selected' : '' ?>>Prix décroissant</option>
    </select>
  </form>

  <!-- Résultats -->
  <section class="results-container">
    <?php if (empty($results)): ?>
      <p style="text-align:center; font-weight:bold;">Aucun hôtel trouvé.</p>
    <?php else: ?>
      <?php foreach ($results as $hotel): ?>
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
    <?php endif; ?>
  </section>

  <footer>
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>

  <script src="../script.js"></script>
</body>
</html>
