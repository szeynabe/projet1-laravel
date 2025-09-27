<!DOCTYPE html>
<html>
<head>
    <title>Liste des notes</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%;margin-top: 10px;}
        th, td { border: 1px solid #000; padding: 10px; text-align: left;text-align: center; }
        th { background-color: #007BFF; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; }
        .btn-edit { background-color: #FFC107; }
        .btn-delete { background-color: #DC3545; }
        .btn-add { background-color: #28A745; }
        .note-content { margin-top: 5px; color: #333; }
        h1{text-align: center;color: #007BFF;}
        .btn-view {background-color: #17A2B8;color: white;padding: 5px 10px;border-radius: 3px;text-decoration: none;}
    </style>
</head>
<body>
    <h1>Mes Notes</h1>

    <a href="<?php echo e(route('notes.create')); ?>" class="btn btn-add">➕ Ajouter une note</a>

    <?php if(session('success')): ?>
        <p style="color:green;"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Title</th>
            <th>Contenu</th>
            <th>Actions</th>
        </tr>
        <?php $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($note->title); ?></td>
            <td>
                <div class="note-content"><?php echo e($note->content); ?></div>
            </td>
            <td>
                <a href="<?php echo e(route('notes.show', $note->id)); ?>" class="btn btn-view">Voir plus</a>
                <a href="<?php echo e(route('notes.edit', $note->id)); ?>" class="btn btn-edit">✏️ Modifier</a>
                <form action="<?php echo e(route('notes.destroy', $note->id)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-delete">❌ Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/index.blade.php ENDPATH**/ ?>