<!DOCTYPE html>
<html>
<head>
    <title>Formulaire Note</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        h1 { color: blue; }
        label { font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: red; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; }
        a { color: blue; text-decoration: none; }
    </style>
</head>
<body>
    <h1><?php echo e(isset($note) ? 'Modifier' : 'Créer'); ?> une note</h1>

    <?php if($errors->any()): ?>
        <ul style="color:red;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>

    <form action="<?php echo e(isset($note) ? route('notes.update', $note->id) : route('notes.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php if(isset($note)): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <p>
            <label>Titre :</label>
            <input type="text" name="title" value="<?php echo e($note->title ?? ''); ?>">
        </p>

        <p>
            <label>Contenu :</label>
            <textarea name="content"><?php echo e($note->content ?? ''); ?></textarea>
        </p>

        <button type="submit"><?php echo e(isset($note) ? 'Modifier' : 'Créer'); ?></button>
    </form>

    <a href="<?php echo e(route('notes.index')); ?>">← Retour à la liste</a>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/form.blade.php ENDPATH**/ ?>