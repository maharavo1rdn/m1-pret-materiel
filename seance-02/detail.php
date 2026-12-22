<?php
require_once __DIR__ . '/inc/function.php';
$id = (int) $_GET['id'] ?? 0;
$equipement = getEquipementById($id);
if ($equipement == null || $id <= 0) {
    if ($id <= 0 || $equipement === null) {
        http_response_code(404);
?>
        <!DOCTYPE html>
        <html lang="fr" data-bs-theme="dark">

        <head>
            <meta charset="UTF-8">
            <title>Prêt introuvable | Prêt de matériel</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="css/style.css" rel="stylesheet">
        </head>

        <body>
            <main class="container py-5 text-center">
                <h1 class="display-4">404</h1>
                <p class="lead">Le prêt demandé est introuvable ou l'identifiant est invalide.</p>
                <a href="liste.php" class="btn btn-primary">Retour à la liste</a>
            </main>
        </body>

        </html>
<?php
        exit;
    }
} else {
    $prets = getAlPretsByEquipementId($id);
}

?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Équipements | Prêt de matériel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@500&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous" />
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="assets/bootstrap-logo.svg" alt="Logo" width="30" height="24"
                        class="d-inline-block align-text-top" />
                    Marque
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <button id="theme-toggle" class="nav-link">
                                Basculer le thème
                            </button>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main class="container py-4">
        <?php if (isset($_GET['success']) && $_GET['success'] === '1') { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Le prêt a bien été enregistré.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        <?php } ?>

        <div class="mb-3">
            <a href="liste.php">← Retour à la liste</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h2 class="h5 mb-1"><?= htmlspecialchars($equipement['reference'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($equipement['designation'], ENT_QUOTES, 'UTF-8') ?></h2>
                    </div><span class="
                    <?php if ($equipement['etat'] === 'Disponible') { ?>
                        <?= 'badge text-bg-success' ?>
                    <?php } elseif ($equipement['etat'] === 'Prêté') { ?>
                        <?= 'badge text-bg-warning' ?>
                    <?php } else { ?>
                        <?= 'badge text-bg-danger' ?>
                        <?php } ?>">
                        <?= htmlspecialchars($equipement['etat']) ?></span>
                </div>

                <div class="mt-3">
                    <?php if ($equipement['etat'] === 'Disponible') { ?>
                        <a href="formulaire.php" class="btn btn-primary btn-sm">Emprunter</a>
                    <?php } ?>
                </div>

            </div>
        </div>

        <h3 class="h6 text-body-secondary text-uppercase mb-2">Historique des prêts</h3>
        <ul class="list-unstyled mb-0">
            <?php if (empty($prets)) { ?>
                <li class="text-body-secondary">Aucun prêt enregistré</li>
            <?php } else { ?>
                <?php foreach ($prets as $pret) { ?>
                    <li class="mb-1">• <?= htmlspecialchars($pret['emprunteur'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($pret['date_sortie'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($pret['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?> <?php if ($pret['date_retour_effective']) { ?> (retour effectif : <?= htmlspecialchars($pret['date_retour_effective'], ENT_QUOTES, 'UTF-8') ?>) <?php } ?></li>
                <?php } ?>
            <?php } ?>
        </ul>

    </main>
    <footer class="border-top mt-5 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script>
        (() => {
            const html = document.documentElement;
            const toggle = document.getElementById('theme-toggle');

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
</body>

</html>