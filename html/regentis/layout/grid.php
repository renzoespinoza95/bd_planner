<?php foreach($rows as $r): ?>
    <?php if($r['parrweb_id']): ?>

        <article class="item thumb span-1">

            <h2><?= htmlspecialchars($r['titulo']) ?></h2>

            <a href="<?= htmlspecialchars($r['url_video']) ?>" class="image">

                <div class="img-wrapper">
                    <div class="custom-loader"></div>

                    <img 
                        data-src="<?= htmlspecialchars($r['url_img']) ?>"
                        class="lazy-img"
                        alt=""
                    >
                </div>

            </a>

        </article>

    <?php endif; ?>
<?php endforeach; ?>