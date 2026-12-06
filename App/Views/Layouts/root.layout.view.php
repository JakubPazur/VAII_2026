<?php
/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoCare</title>
    <link rel="stylesheet" href="<?= $link->asset('css/autocare.css') ?>">
    <script defer src="<?= $link->asset('js/servis.js') ?>"></script>
</head>
<body>
<div class="page">
    <header class="header">
        <h1>AutoCare</h1>
        <div class="account">
            <?php if ($user->isLoggedIn()): ?>
                <span><?= e($user->getName()) ?></span>
                <form method="post" action="?c=Auth&amp;a=logout"><button type="submit">Odhlásiť sa</button></form>
            <?php endif; ?>
        </div>
    </header>
    <nav class="navigation" aria-label="Hlavná navigácia">
        <a href="/?c=Home&a=index">Dashboard</a>
        <a href="/?c=Vozidlo&a=index">Moje vozidlá</a>
        <a href="/?c=Servis&a=index">Servisné záznamy</a>
        <a href="/?c=Home&a=detail">Plán údržby</a>
        <a href="/?c=Home&a=detail">Dokumenty</a>
        <a href="/?c=Home&a=index">Profil</a>
    </nav>
    <main><?= $contentHTML ?></main>
    <footer>AutoCare – správa vozidiel a servisnej histórie</footer>
</div>
</body>
</html>
