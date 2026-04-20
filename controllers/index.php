<?php
session_start();

require_once __DIR__ . '/../inc/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
   header('Location: /eval(php)/exam-blanc/examphp/index.php?route=login');
    exit;
}

// Charger le template
$fichier = file_get_contents(__DIR__ . '/../template/index.html');

// Récupérer l'id de l'utilisateur connecté
$idUtilisateur = $_SESSION['user']['id'];

// Requête pour récupérer ses fichiers
$req = $pdo->prepare("SELECT * FROM fichiers WHERE id_utilisateur = ?");
$req->execute([$idUtilisateur]);
$liste = $req->fetchAll(PDO::FETCH_ASSOC);

// Construire la liste HTML
$listeFichiers = '';

if (!empty($liste)) {
    foreach ($liste as $element) {
        $listeFichiers .= '<li>' . htmlspecialchars($element['fichier']) . '</li>';
    }
} else {
    $listeFichiers = '<li>Aucun fichier</li>';
}

// Remplacer le placeholder
$fichier = str_replace('[LISTEFICHIERS]', $listeFichiers, $fichier);

// Afficher la page
echo $fichier;
?>