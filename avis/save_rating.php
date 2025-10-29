<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $hotelId = $_POST['hotel_id'] ?? '';
  $note = $_POST['note'] ?? '';
  $commentaire = trim($_POST['commentaire'] ?? '');

  if ($hotelId && $note && $commentaire !== '') {
    $ligne = date('Y-m-d H:i:s') . " | Hôtel ID: $hotelId | Note: $note | Commentaire: " . str_replace(["\r", "\n"], " ", $commentaire) . "\n";
    file_put_contents('../data/avis.txt', $ligne, FILE_APPEND); // chemin mis à jour
    echo 'success';
  } else {
    echo 'incomplet';
  }
} else {
  echo 'invalid';
}
