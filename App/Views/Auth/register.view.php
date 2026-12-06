<?php $view->setLayout('auth'); ?>
<div class="container">
    <h1>AutoCare</h1>
    <h2>Registrácia</h2>
    <p><?= e($message ?? '') ?></p>
    <form method="post" action="?c=Auth&amp;a=register">
        <p><label for="username">Meno</label><br><input id="username" name="username" maxlength="100" required></p>
        <p><label for="password">Heslo</label><br><input id="password" name="password" type="password" minlength="6" maxlength="72" required></p>
        <button type="submit">Registrovať sa</button>
    </form>
    <p><a href="?c=Auth&amp;a=login">Späť na prihlásenie</a></p>
</div>
