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
  <main>
    <div class="container py-4">
      <h2 class="mb-3">Équipements</h2>
      <div class="table-responsive">
        <table class="table table-hover align-middle table-striped">
          <thead>
            <tr>
              <th>Référence</th>
              <th>Désignation</th>
              <th>État</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>VP-001</td>
              <td>Vidéoprojecteur Epson EB-X06</td>
              <td><span class="badge text-bg-success">Disponible</span></td>
              <td>
                <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a>
              </td>
            </tr>
            <tr>
              <td>CB-004</td>
              <td>Câble HDMI 2.0 Haute Vitesse (3m)</td>
              <td><span class="badge text-bg-warning">Prêté</span></td>
              <td>
                <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a>
              </td>
            </tr>
            <tr>
              <td>EC-012</td>
              <td>Écran PC Dell UltraSharp 24"</td>
              <td><span class="badge text-bg-danger">En panne</span></td>
              <td>
                <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a>
              </td>
            </tr>
            <tr>
              <td>PC-008</td>
              <td>Ordinateur portable Lenovo ThinkPad T14</td>
              <td><span class="badge text-bg-success">Disponible</span></td>
              <td>
                <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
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