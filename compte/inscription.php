<?php
session_start();
require_once '../includes/auth.php';

// Rediriger si déjà connecté
if (isLoggedIn()) {
    header("Location: profil.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$name || strlen($password) < 8) {
        $error = "Veuillez remplir tous les champs correctement (mot de passe minimum 8 caractères)";
    } elseif (registerUser($name, $email, $password)) {
        header("Location: profil.php");
        exit;
    } 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte – MyTravelStay</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="account-background">
  <div class="page-wrapper">
    <div class="header-top">
      <img src="../images/logo.jpg" alt="MyTravelStay" class="site-logo">
      <nav>
        <a href="../index.html">Accueil</a>
        <a href="../pages/hotels.php">Hôtels</a>
        <a href="../pages/reservations.php">Mes Réservations</a>
      </nav>
    </div>

    <main class="account-container">
      <h2>Créer un compte</h2>

      <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label for="name">Nom complet</label>
          <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
          <label for="password">Mot de passe (min 8 caractères)</label>
          <input type="password" id="password" name="password" minlength="8" required>
        </div>

        <button type="submit" class="details-btn">S'inscrire</button>
      </form>

      <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
    </main>

    <footer class="footer-connect">
      <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
    </footer>
  </div>
</body>
</html>
