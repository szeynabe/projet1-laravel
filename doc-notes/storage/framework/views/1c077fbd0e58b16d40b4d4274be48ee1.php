<!DOCTYPE html>
<html>
<head>
    <title>Détail Note</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f8f9fa;
        }
        h1 {
            color: #e60000;
        }
        p {
            font-size: 18px;
            background: white;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }
        a {
            display: inline-block;
            margin: 5px 0;
            padding: 8px 14px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-back {
            background: #0066cc;
            color: white;
        }
        .btn-edit {
            background: #e6b800;
            color: white;
        }
        a:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <h1><?php echo e($note->title); ?></h1>
    <p><?php echo e($note->content); ?></p>

    <a class="btn-back" href="<?php echo e(route('notes.index')); ?>">← Retour</a>
    <a class="btn-edit" href="<?php echo e(route('notes.edit', $note->id)); ?>">✏️ Modifier</a>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/notes/show.blade.php ENDPATH**/ ?>