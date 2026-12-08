<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?php echo $__env->yieldContent('title'); ?> | EDROLAINE</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #1A1D26; color: #fff; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; text-align: center; padding: 24px; }
        .code { font-size: 15px; letter-spacing: 3px; text-transform: uppercase; color: #4FB8E6; }
        h1 { font-size: 34px; margin: 10px 0 12px; }
        p { color: rgba(255,255,255,.78); max-width: 520px; margin: 0 auto 28px; line-height: 1.6; }
        a { display: inline-block; background: #CF0606; color: #fff; padding: 14px 24px; border-radius: 4px; text-decoration: none; font-weight: 600; }
        .bar { width: 64px; height: 4px; background: #018EC6; margin: 0 auto 22px; }
    </style>
</head>
<body>
    <main>
        <div class="code">Erro <?php echo $__env->yieldContent('code'); ?></div>
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <div class="bar"></div>
        <p><?php echo $__env->yieldContent('message'); ?></p>
        <a href="<?php echo e(url('/')); ?>">Voltar ao início</a>
    </main>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/errors/minimal-edrolaine.blade.php ENDPATH**/ ?>