<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmacia aprovada</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2 style="margin-bottom: 12px;">Farmacia aprovada no IdeFarm</h2>
    <p style="margin: 0 0 10px 0;">A farmacia <strong><?php echo e($pharmacyName); ?></strong> foi aprovada pelo administrador.</p>
    <p style="margin: 0 0 10px 0;">Ja pode aceder ao sistema pelo link abaixo:</p>
    <p style="margin: 0 0 14px 0;">
        <a href="<?php echo e($loginUrl); ?>" style="color: #1d4ed8; font-weight: 600;">Aceder ao sistema</a>
    </p>
    <p style="margin: 0;">Se for o primeiro acesso, o sistema vai pedir a troca da senha inicial.</p>
</body>
</html>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\emails\pharmacy-approved.blade.php ENDPATH**/ ?>