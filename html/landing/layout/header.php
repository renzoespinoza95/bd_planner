<header id="header">
    <div class="content">
        <h1><a href="#"><?= htmlspecialchars($pagweb['titulo']) ?></a></h1>
        <p><?= htmlspecialchars($siteDescripcion) ?></p>

        <ul class="actions">
            <li><a href="#" class="button primary icon solid fa-download">Playstore</a></li>
            <li>
                <a href="#one" class="button primary icon solid fa-chevron-down scrolly">
                    Learn More
                </a>
            </li>
        </ul>
    </div>

    <?php if(!empty($headerImage)): ?>
    <div class="image phone">
        <div class="inner">
            <img 
                src="<?= $imgBaseFullPag . '/' . htmlspecialchars($headerImage) ?>" 
                alt="" 
            />
        </div>
    </div>
    <?php endif; ?>
</header>