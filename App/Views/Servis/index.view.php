<p class="breadcrumb">Moje vozidlá / Servisná história</p>
<section class="history">
<div class="section-title"><h2>Servisné záznamy</h2><a class="action-link" href="?c=Servis&amp;a=pridat">Pridať servisný záznam</a></div>
<div id="servis-filtre" hidden>
    <p><label for="servis-search">Vyhľadávanie:</label> <input id="servis-search" type="search"></p>
    <p><label for="servis-car">Vozidlo:</label> <select id="servis-car"><option value="">Všetky vozidlá</option></select></p>
    <p><label for="servis-sort">Zoradiť:</label> <select id="servis-sort">
        <option value="original">Pôvodné poradie</option>
        <option value="cheap">Najnižšia cena</option>
        <option value="expensive">Najvyššia cena</option>
    </select> <button type="button" id="servis-reset">Zrušiť filtre</button></p>
    <p aria-live="polite">Počet záznamov: <strong id="servis-count">0</strong> | Celkové náklady: <strong id="servis-total">0 €</strong></p>
</div>
<div class="table-wrap"><table><thead><tr><th>Vozidlo</th><th>Dátum</th><th>Typ úkonu</th><th>Kilometre</th><th>Cena</th><th>Akcie</th></tr></thead><tbody id="servis-rows">
<?php $map = []; foreach ($vozidla as $v) $map[$v->id] = $v->znacka . ' ' . $v->model . ' (' . $v->ecv . ')'; ?>
<?php foreach ($zaznamy as $z): ?>
<tr data-car="<?= (int)$z->vozidlo_id ?>" data-price="<?= htmlspecialchars((string)$z->cena) ?>" data-km="<?= (int)$z->kilometre ?>" data-date="<?= htmlspecialchars($z->datum) ?>"><td><?= htmlspecialchars($map[$z->vozidlo_id] ?? 'Neznáme vozidlo') ?></td><td><?= htmlspecialchars($z->datum) ?></td><td><?= htmlspecialchars($z->typ_ukonu) ?></td><td><?= (int)$z->kilometre ?> km</td><td><?= number_format((float)$z->cena, 2, ',', ' ') ?> €</td><td>
<a href="?c=Servis&amp;a=upravit&amp;id=<?= (int)$z->id ?>">Upraviť</a>
<form method="post" action="?c=Servis&amp;a=vymazat" style="display:inline" onsubmit="return confirm('Naozaj vymazať záznam?')"><input type="hidden" name="id" value="<?= (int)$z->id ?>"><button type="submit" class="text-button">Vymazať</button></form>
</td></tr>
<?php endforeach; ?>
<?php if (!$zaznamy): ?><tr id="servis-empty"><td colspan="6">Zatiaľ žiadne záznamy.</td></tr><?php endif; ?>
</tbody></table></div></section>
<p><a href="?c=Vozidlo&amp;a=index">Späť na vozidlá</a></p>
