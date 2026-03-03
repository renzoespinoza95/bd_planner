<?php
// $rows y $pagTitulo vienen del endpoint

include VARPATH . '/html/regentis/layout/head.php';
?>

<body class="is-preload">

<?php include VARPATH . '/html/regentis/layout/loader-modal.php'; ?>

<div id="wrapper">

    <section id="main">
        <div class="items">

            <?php include VARPATH . '/html/regentis/layout/header-intro.php'; ?>

            <?php include VARPATH . '/html/regentis/layout/grid.php'; ?>

        </div>
    </section>

    <?php include VARPATH . '/html/regentis/layout/footer.php'; ?>

</div>

<?php include VARPATH . '/html/regentis/layout/scripts.php'; ?>

</body>
</html>