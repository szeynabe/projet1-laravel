<!DOCTYPE html>
<html>
<head>
    <title>Formulaire Note</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 20px;
        }
        h1 {
            color: #0066cc;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 6px;
            max-width: 500px;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            color: #e60000;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #0066cc;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #e60000;
        }
        .errors {
            color: red;
            font-weight: bold;
        }
        a {
            color: #0066cc;
            text-decoration: none;
        }
        a:hover {
            color: #e60000;
        }
    </style>
</head>
<body>
    <h1><?php echo e(isset($note) ? '✏️ Modifier' : '➕ Créer'); ?> une note</h1>

    <?php if($errors->any()): ?>
        <ul class="errors">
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

        <button type="submit"><?php echo e(isset($note) ? '✔ Modifier' : '✔ Créer'); ?></button>
    </form>

    <br>
    <a href="<?php echo e(route('notes.index')); ?>">← Retour à la liste</a>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\projet1-laravel\doc-notes\resources\views/notes/form.blade.php ENDPATH**/ ?>