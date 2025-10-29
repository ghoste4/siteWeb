<?php
session_start();
require_once '../includes/auth.php';

if (isLoggedIn()) {
    header("Location: profil.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($email && $password && authenticateUser($email, $password)) {
        header("Location: profil.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion – MyTravelStay</title>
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
    <h2>Connexion</h2>

    <?php if ($error): ?>
      <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
      </div>

      <button type="submit" class="details-btn">Se connecter</button>
    </form>

    <p style="margin-top: 20px; text-align:center;">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
  </main>

  <footer class="footer-connect">
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>

</body>
</html>
