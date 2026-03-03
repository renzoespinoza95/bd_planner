<!DOCTYPE HTML>
<html>
<head>
    <title><?= htmlspecialchars($pagTitulo) ?></title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <base href="<?php echo $varhost . "/html/regentis/" ?>">
    <link rel="stylesheet" href="assets/css/main.css" />
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>

    <style>
        /* MODAL INICIAL */
        .modal-loader {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.85);
            display:flex;
            justify-content:center;
            align-items:center;
            z-index:9999;
        }
        .modal-loader img{
            max-width:400px;
            border-radius:10px;
        }

        /* WRAPPER IMAGEN */
        .img-wrapper {
            position: relative;
            min-height:150px;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#111;
        }

        /* CUSTOM LOADER */
        .custom-loader {
          width: 45px;
          aspect-ratio: 1;
          --c:no-repeat linear-gradient(#766DF4 0 0);
          background: 
            var(--c) 0    0,
            var(--c) 0    100%, 
            var(--c) 50%  50%,   
            var(--c) 100% 0, 
            var(--c) 100% 100%;
          animation: b3 1s infinite alternate;
        }

        @keyframes b3 {
         0%,10%   {background-size:20% 100%}
         50%      {background-size:20%  20%}
         90%,100% {background-size:100% 20%}
        }

        .lazy-img {
            display:none;
            width:100%;
        }
    </style>
</head>