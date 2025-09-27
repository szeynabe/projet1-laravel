<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Notes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5 text-center">
        <h1 class="mb-4"style="color:#007BFF">Bienvenue dans l'application de Notes</h1>
        <p class="lead">Gérez facilement vos notes : créez, modifiez, consultez et supprimez en toute simplicité.</p>

        <div class="mt-4">
            <a href="<?php echo e(route('notes.index')); ?>" class="btn btn-primary btn-lg">📒 Voir mes notes</a>
            <a href="<?php echo e(route('notes.create')); ?>" class="btn btn-success btn-lg">✍️ Ajouter une note</a>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/accueil.blade.php ENDPATH**/ ?>