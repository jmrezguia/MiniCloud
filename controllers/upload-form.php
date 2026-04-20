<?php
session_start();

require_once __DIR__ . '/../inc/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: /eval(php)/exam-blanc/examphp/index.php?route=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['files']['name'][0])) {
    $idUtilisateur = $_SESSION['user']['id'];

    $dossierUpload = __DIR__ . '/../uploads/';

    if (!is_dir($dossierUpload)) {
        mkdir($dossierUpload, 0777, true);
    }

    foreach ($_FILES['files']['name'] as $key => $nomFichier) {
        if (!empty($nomFichier)) {
            $nomFinal = time() . '_' . basename($nomFichier);
            $tmpName = $_FILES['files']['tmp_name'][$key];
            $destination = $dossierUpload . $nomFinal;

            if (move_uploaded_file($tmpName, $destination)) {
                $req = $pdo->prepare("INSERT INTO fichiers (id_utilisateur, fichier) VALUES (?, ?)");
                $req->execute([$idUtilisateur, $nomFinal]);
            }
        }
    }

    header('Location: /eval(php)/exam-blanc/examphp/index.php?route=index');
    exit;
}

$fichier = file_get_contents(__DIR__ . '/../template/upload.html');
echo $fichier;
?>