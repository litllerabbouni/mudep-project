<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — MUDEP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <h1 class="h4 mb-4">Connexion à l'administration</h1>
                        <p class="text-muted mb-4">
                            L'authentification n'est pas encore configurée. Suivez les instructions dans le fichier
                            <code>SETUP-MUDEP.md</code> pour installer Laravel Breeze ou les vues d'auth AdminLTE.
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-primary">Retour au site</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
