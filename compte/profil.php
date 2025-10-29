<?php
session_start();
require_once '../includes/auth.php';

if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon Profil – MyTravelStay</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body class="account-background">

  <div class="header-top">
    <img src="../images/logo.jpg" alt="MyTravelStay" class="site-logo">
    <nav>
      <a href="../index.html">Accueil</a>
      <a href="../pages/hotels.php">Hôtels</a>
      <a href="../pages/reservations.php">Mes Réservations</a>
    </nav>
  </div>

  <main class="account-container">
    <h2>Mon Profil</h2>

    <div style="font-size: 18px; margin-bottom: 20px;">
      <p><strong>Nom :</strong> <?= htmlspecialchars($user['name']) ?></p>
      <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
    </div>

    <div style="text-align: center;">
      <a href="deconnexion.php" class="details-btn">Se déconnecter</a>
    </div>
  </main>

  <footer class="footer-connect">
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>
</body>
</html>

