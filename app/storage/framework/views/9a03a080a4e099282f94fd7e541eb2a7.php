<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('title'); ?> · CMS EDROLAINE</title>
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/trucker/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/trucker/css/font-awesome-pro.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset_v('assets/css/admin.css')); ?>">
</head>
<body>
<div class="a-auth">
    <div class="a-auth__side">
        <img src="<?php echo e(asset('assets/img/logo-edrolaine-claro.png')); ?>" alt="EDROLAINE" style="height:46px;width:auto">
        <div>
            <h1>Gestão de conteúdos</h1>
            <p class="mt-3">Serviços, projectos, clientes, parceiros, mensagens e pedidos de proposta do website da EDROLAINE, num único painel.</p>
        </div>
        <p class="small mb-0">Área reservada. O acesso é registado.</p>
    </div>
    <div class="a-auth__form">
        <div class="a-auth__box">
            <img src="<?php echo e(asset('assets/img/logo-edrolaine.png')); ?>" alt="EDROLAINE" class="d-lg-none mb-4" style="height:40px;width:auto">
            <?php echo $__env->yieldContent('content'); ?>
            <p class="small text-muted mt-4 mb-0"><a href="<?php echo e(route('home')); ?>"><i class="fas fa-arrow-left me-1"></i>Voltar ao website</a></p>
        </div>
    </div>
</div>
<script>
    document.addEventListener('submit', function (e) { setTimeout(function () { e.target.querySelectorAll('button[type=submit]').forEach(function (b) { b.disabled = true; }); }, 0); });
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\edrolaine\app\resources\views/admin/layouts/auth.blade.php ENDPATH**/ ?>