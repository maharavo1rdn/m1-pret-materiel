<?php
$titre      = $titre      ?? "Équipements | Prêt de matériel";
$pageActive = $pageActive ?? '';

$navClass = fn(string $page): string =>
    'nav-link' . ($pageActive === $page ? ' active' : '');
$navAria = fn(string $page): string =>
    $pageActive === $page ? ' aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/bootstrap-logo.svg" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                Marque
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <button id="theme-toggle" class="nav-link">Basculer le thème</button>
                    </li>
                    <li class="nav-item">
                        <a class="<?= $navClass('liste') ?>" href="liste.php"<?= $navAria('liste') ?>>Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="<?= $navClass('formulaire') ?>" href="formulaire.php"<?= $navAria('formulaire') ?>>Nouveau prêt</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>