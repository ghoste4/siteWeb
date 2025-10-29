<?php
session_start();

// Redirection si l'utilisateur n'est pas connecté ou si données manquantes
if (!isset($_SESSION['user']) || !isset($_POST['hotel_id']) || !isset($_POST['comment'])) {
    header("Location: ../pages/hotels.php");
    exit;
}

// Récupération des données du formulaire
$hotel_id = intval($_POST['hotel_id']);
$comment = trim($_POST['comment']);
$rating = intval($_POST['rating']);
$user_email = $_SESSION['user']['email'];
$user_name = $_SESSION['user']['name'];
$date = date("Y-m-d H:i:s");

// Construction de la ligne à écrire
$line = "$hotel_id|$user_email|$user_name|$date|$rating|$comment\n";

// Écriture dans le fichier avis
file_put_contents("../data/avis.txt", $line, FILE_APPEND);

// Redirection vers la page de l'hôtel
header("Location: ../pages/details.php?id=$hotel_id");
exit;
