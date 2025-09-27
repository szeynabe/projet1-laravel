<!DOCTYPE html>
<html>
<head>
    <title>Détails de la note</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .card {
            border: 1px solid #007BFF;
            border-radius: 5px;
            padding: 20px;
            background-color: #F9F9F9;
            width: 60%;
            margin: auto;
        }
        h2 { color: #007BFF; }
        p { font-size: 16px; color: #333; }
        .btn-back {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background-color: #6C757D;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2><?php echo e($note->title); ?></h2>
        <p><strong>Contenu :</strong></p>
        <p><?php echo e($note->content); ?></p>

        <a href="<?php echo e(route('notes.index')); ?>" class="btn-back">⬅️ Retour à la liste</a>
    </div>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/show.blade.php ENDPATH**/ ?>