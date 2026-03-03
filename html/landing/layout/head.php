<!DOCTYPE HTML>
<html>
<head>
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />

    <meta name="description" content="<?= htmlspecialchars($siteDescripcion) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($siteKeywords) ?>">

    <base href="<?php echo $varhost . '/html/' ?>">

    <link rel="stylesheet" href="landing/assets/css/main.css" />
    

    <noscript>
        <link rel="stylesheet" href="landing/assets/css/noscript.css" />
    </noscript>

    <style>
        :root {
            --accent-color: <?= htmlspecialchars($siteColor) ?>;
        }
    </style>
</head>