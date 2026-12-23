<?php
// Variables attendues : $code (int), $message (string)
// Le layout est déjà autour (navbar + footer) → ce gabarit = contenu central

$libelles = [
    400 => 'Requête invalide',
    403 => 'Accès interdit',
    404 => 'Page introuvable',
    405 => 'Méthode non autorisée',
    500 => 'Erreur interne',
];
$libelle = $libelles[$code] ?? 'Erreur';
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-5">

                    <div class="display-1 fw-bold text-body-tertiary mb-2">
                        <?= (int) $code ?>
                    </div>

                    <h1 class="h4 mb-3"><?= e($libelle) ?></h1>

                    <p class="text-body-secondary mb-4">
                        <?= e($message) ?>
                    </p>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="<?= e(url('/')) ?>" class="btn btn-primary">
                            Accueil
                        </a>
                        <a href="<?= e(url('equipements')) ?>" class="btn btn-outline-secondary">
                            Équipements
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>