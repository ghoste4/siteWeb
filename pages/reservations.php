<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'clear') {
  file_put_contents('../data/reservations_data.php', '<?php return [];');
  header("Location: reservations.php");
  exit;
}

$reservations = include('../data/reservations_data.php');
$hotels = include('../data/hotels_data.php');

function getHotelName($id, $hotels) {
  foreach ($hotels as $h) {
    if ($h['id'] == $id) return $h['nom'];
  }
  return "(Hôtel inconnu)";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes Réservations - MyTravelStay</title>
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
      <h1 class="hero-title">Mes Réservations</h1>
      <p class="hero-sub">Vos séjours prévus</p>
    </div>
  </header>

  <div style="max-width: 800px; margin: 20px auto; text-align: center;">
    <form method="post" style="display: inline-block; margin-right: 10px;">
      <input type="hidden" name="action" value="clear">
      <button type="submit" class="details-btn" style="background-color: #e74c3c; color: white;">🗑 Supprimer toutes les réservations</button>
    </form>
  </div>

  <main class="results-container" style="max-width: 800px; margin-top: 40px;">
    <?php if (empty($reservations)): ?>
      <p style="text-align:center; font-weight:bold;">Aucune réservation enregistrée.</p>
    <?php else: ?>
      <?php foreach ($reservations as $res): ?>
        <div class="hotel-card">
          <div class="hotel-info">
            <h2><?= htmlspecialchars(getHotelName($res['hotel_id'], $hotels)) ?></h2>
            <p><strong>Nom :</strong> <?= htmlspecialchars($res['nom']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($res['email']) ?></p>
            <p><strong>Séjour :</strong> du <?= htmlspecialchars($res['checkin']) ?> au <?= htmlspecialchars($res['checkout']) ?></p>
            <p><strong>Personnes :</strong> <?= (int)$res['guests'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </main>

  <footer>
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>

  <script src="../script.js"></script>
</body>
</html>
