<?php
require_once __DIR__ . '/../inc/function.php';

$emprunteur = $_POST['emprunteur'] ?? '';
$email = $_POST['email'] ?? '';
$equipement_id = (int) ($_POST['equipement_id'] ?? 0);
$date_sortie = $_POST['date_sortie'] ?? '';
$date_retour = $_POST['date_retour'] ?? '';
$remarques = $_POST['remarques'] ?? null;
