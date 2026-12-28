<?php

$chemin = chemin_courant();
$navActif = fn(string $prefixe): string =>
'nav-link' . (str_starts_with($chemin, $prefixe) ? ' active' : '');
$navAria = fn(string $prefixe): string =>
str_starts_with($chemin, $prefixe) ? ' aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($titre ?: NOM_APPLICATION) ?> | <?= e(NOM_APPLICATION) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="<?= e(url('css/style.css')) ?>" rel="stylesheet" />
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="<?= e(url('/')) ?>">
                    <img src="<?= e(url('assets/bootstrap-logo.svg')) ?>" alt="Logo" width="30" height="24"
                        class="d-inline-block align-text-top" />
                    <?= e(NOM_APPLICATION) ?>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <button id="theme-toggle" class="nav-link" type="button">
                                <i class="bi bi-circle-half me-1"></i> Thème
                            </button>
                        </li>

                        <li class="nav-item">
                            <a class="<?= $navActif('/equipements') ?>" href="<?= e(url('equipements')) ?>" <?= $navAria('/equipements') ?>>
                                <i class="bi bi-list-ul me-1"></i> Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="<?= $navActif('/prets/nouveau') ?>" href="<?= e(url('prets/nouveau')) ?>" <?= $navAria('/prets/nouveau') ?>>
                                <i class="bi bi-plus-circle me-1"></i> Nouveau prêt
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="<?= $navActif('/prets/retard') ?>" href="<?= e(url('prets/retard')) ?>" <?= $navAria('/prets/retard') ?>>
                                <i class="bi bi-exclamation-triangle me-1"></i> Retards
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <?= $contenu ?>

    <footer class="border-top mt-5 py-3 text-center text-body-secondary small">
        <p class="mb-0">© <?= date('Y') ?> ITUniversity</p>
    </footer>

    <script>
        (() => {
            const html = document.documentElement;
            const toggle = document.getElementById('theme-toggle');
            if (!toggle) return;

            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            html.setAttribute('data-bs-theme', stored || (prefersDark ? 'dark' : 'light'));

            toggle.addEventListener('click', () => {
                const current = html.getAttribute('data-bs-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-bs-theme', next);
                localStorage.setItem('theme', next);
            });
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>