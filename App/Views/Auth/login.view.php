<?php $view->setLayout('auth'); ?>
<div class="container">
    <h1>AutoCare</h1>
    <h2>Prihlásenie</h2>
    <p><?= e($message ?? '') ?></p>
    <form method="post" action="?c=Auth&amp;a=login">
        <p><label for="username">Meno</label><br><input id="username" name="username" required></p>
        <p><label for="password">Heslo</label><br><input id="password" name="password" type="password" required></p>
        <button type="submit">Prihlásiť sa</button>
    </form>
    <p><a href="?c=Auth&amp;a=register">Registrovať sa</a></p>
</div>
