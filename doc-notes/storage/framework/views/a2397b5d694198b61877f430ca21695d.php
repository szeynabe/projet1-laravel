<!DOCTYPE html>
<html>
<head>
    <title>Liste des notes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            color: #333;
            margin: 20px;
        }
        h1 {
            color: #e60000; /* Rouge */
        }
        a {
            text-decoration: none;
            color: #0066cc; /* Bleu */
            font-weight: bold;
        }
        a:hover {
            color: #e60000;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            margin: 2px;
            display: inline-block;
        }
        .btn-add {
            background: #0066cc;
            color: white;
        }
        .btn-edit {
            background: #e6b800;
            color: white;
        }
        .btn-delete {
            background: #e60000;
            color: white;
            border: none;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #0066cc;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        .success {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>📘 Mes Notes</h1>

    <a class="btn btn-add" href="<?php echo e(route('notes.create')); ?>">➕ Ajouter une note</a>

    <?php if(session('success')): ?>
        <p class="success"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Title</th>
            <th>Actions</th>
        </tr>
        <?php $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($note->title); ?></td>
            <td>
                <a class="btn btn-view" href="<?php echo e(route('notes.show', $note->id)); ?>">👀 Voir</a>
                <a class="btn btn-edit" href="<?php echo e(route('notes.edit', $note->id)); ?>">✏️ Modifier</a>
                <form action="<?php echo e(route('notes.destroy', $note->id)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn-delete" type="submit">❌ Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>
</html><?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/notes/index.blade.php ENDPATH**/ ?>