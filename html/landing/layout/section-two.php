<section id="two" class="wrapper">
    <div class="inner alt">

    <?php foreach($parrwebs as $r): ?>

        <section class="spotlight">
            <?php if(!empty($r['url_img'])): ?>
            <div class="image">
                <img 
                    src="<?= $imgBaseFullParr . '/' . htmlspecialchars($r['url_img']) ?>" 
                    alt=""
                />
            </div>
            <?php endif; ?>

            <div class="content">
                <h3><?= htmlspecialchars($r['titulo']) ?></h3>
                <div><?= $r['contenido'] ?></div>
            </div>
        </section>

    <?php endforeach; ?>

    </div>
</section>