<?php $first = $parrwebs[0] ?? null; ?>

<?php if($first): ?>
<section id="one" class="wrapper style2 special">
    <header class="major">
        <h2><?= htmlspecialchars($first['titulo']) ?></h2>
    </header>
</section>
<?php endif; ?>