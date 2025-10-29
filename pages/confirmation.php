<?php
// Inclure ou créer le fichier de réservation
$reservations = file_exists('../data/reservations_data.php') ? include('../data/reservations_data.php') : [];

$reservations[] = [
  'hotel_id' => $_POST['hotel_id'] ?? '',
  'nom' => $_POST['nom'] ?? '',
  'email' => $_POST['email'] ?? '',
  'checkin' => $_POST['checkin'] ?? '',
  'checkout' => $_POST['checkout'] ?? '',
  'guests' => $_POST['guests'] ?? ''
];

// Sauvegarder dans le bon fichier
file_put_contents('../data/reservations_data.php', '<?php return ' . var_export($reservations, true) . ';');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Confirmation - MyTravelStay</title>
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
      <h1 class="hero-title">Merci pour votre réservation !</h1>
      <p class="hero-sub">Un e-mail de confirmation vous a été envoyé.</p>
    </div>
  </header>

  <main style="max-width: 600px; margin: 40px auto; text-align: center;">
    <p style="font-size: 18px; color: var(--main-color);">
      Nous sommes ravis de vous accueillir prochainement.<br>
      N'hésitez pas à consulter vos réservations.
    </p>
    <a href="reservations.php" class="details-btn" style="margin-top: 20px; display: inline-block;">Voir mes réservations</a>
  </main>

  <footer>
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>
</body>
</html>
