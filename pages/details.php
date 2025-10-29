<?php
session_start();

$id = $_GET['id'] ?? null;
if (!$id) {
  echo "<p>Erreur : ID d'hôtel manquant.</p>";
  exit;
}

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
  <title><?= htmlspecialchars($hotel['nom']) ?> – MyTravelStay</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .comments-section {
      margin: 40px 0;
      padding: 30px;
      background: #f9f9f9;
      border-radius: 8px;
    }
    .comment {
      padding: 20px;
      margin-bottom: 20px;
      background: white;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .comment-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      flex-wrap: wrap;
    }
    .comment-user {
      font-weight: bold;
      color: #2c3e50;
    }
    .comment-rating {
      color: #d4af37;
    }
    .comment-date {
      color: #777;
      font-size: 0.9em;
    }
    .comment-text {
      line-height: 1.6;
    }
    .add-comment {
      margin-top: 30px;
      padding: 20px;
      background: white;
      border-radius: 5px;
    }
  </style>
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
      <h1 class="hero-title"><?= htmlspecialchars($hotel['nom']) ?></h1>
      <p class="hero-sub"><?= htmlspecialchars($hotel['ville']) ?> – <?= $hotel['prix'] ?> €/nuit</p>
    </div>
  </header>

  <main class="results-container" style="max-width: 800px; margin-top: 40px;">
    <div class="hotel-card" style="box-shadow: 0 6px 20px rgba(0,0,0,0.15);">
      <img src="../<?= $hotel['image'] ?>" alt="<?= htmlspecialchars($hotel['nom']) ?>" style="max-height: 400px; object-fit: cover;">
      <div class="hotel-info">
        <p><strong>Ville :</strong> <?= htmlspecialchars($hotel['ville']) ?></p>
        <p><strong>Prix :</strong> <?= $hotel['prix'] ?> €/nuit</p>
        <p><strong>Étoiles :</strong> <?= str_repeat('⭐', $hotel['etoiles']) ?></p>
        <p style="margin-top: 15px;">
          <?= nl2br(htmlspecialchars($hotel['description'])) ?>
        </p>
        <a href="reservation.php?id=<?= $hotel['id'] ?>" class="details-btn" style="margin-top: 25px;">Réserver cette chambre</a>
      </div>
    </div>

    <section class="comments-section">
      <h2>Commentaires (<?= count($hotel['commentaires']) ?>)</h2>

      <?php foreach ($hotel['commentaires'] as $comment): ?>
        <div class="comment">
          <div class="comment-header">
            <span class="comment-user"><?= htmlspecialchars($comment['user_name']) ?></span>
            <span class="comment-rating"><?= str_repeat('★', $comment['rating']) ?></span>
            <span class="comment-date"><?= date('d/m/Y', strtotime($comment['date'])) ?></span>
          </div>
          <p class="comment-text"><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
        </div>
      <?php endforeach; ?>

      <?php
      if (file_exists('../data/avis.txt')) {
        $lines = file('../data/avis.txt');
        foreach ($lines as $line) {
          list($hotelIdTxt, $email, $name, $date, $rating, $text) = explode("|", $line);
          if ((int)$hotelIdTxt === $hotel['id']) {
            ?>
            <div class="comment">
              <div class="comment-header">
                <span class="comment-user"><?= htmlspecialchars($name) ?></span>
                <span class="comment-rating"><?= str_repeat('★', (int)$rating) ?></span>
                <span class="comment-date"><?= date('d/m/Y', strtotime($date)) ?></span>
              </div>
              <p class="comment-text"><?= nl2br(htmlspecialchars($text)) ?></p>
            </div>
            <?php
          }
        }
      }
      ?>

      <div class="add-comment">
        <h3>Laisser un commentaire</h3>
        <?php if (isset($_SESSION['user'])): ?>
          <form id="comment-form" action="../avis/ajouter_commentaire.php" method="POST">
            <input type="hidden" name="hotel_id" value="<?= $hotel['id'] ?>">

            <div>
              <label>Note :</label>
              <select name="rating" required>
                <option value="5">★★★★★</option>
                <option value="4">★★★★☆</option>
                <option value="3">★★★☆☆</option>
                <option value="2">★★☆☆☆</option>
                <option value="1">★☆☆☆☆</option>
              </select>
            </div>

            <div>
              <textarea name="comment" placeholder="Votre avis..." required></textarea>
            </div>

            <button type="submit">Envoyer</button>
          </form>
        <?php else: ?>
          <p>Veuillez <a href="../compte/connexion.php">vous connecter</a> pour laisser un commentaire.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 MyTravelStay – Tous droits réservés</p>
  </footer>

  <script src="../script.js"></script>
</body>
</html>
