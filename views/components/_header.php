<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? '' ?> | Ledstrip</title>
    <link rel="preload" href="/static/assets/fonts/sora.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/static/assets/fonts/bungee.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/static/css/output.css" rel="stylesheet">
    <link href="/static/css/styles.css" rel="stylesheet">
    <link rel="shortcut icon" href="/static/assets/favicon.png" type="image/x-icon" />

    <script src="/static/js/mixhtml.js" defer></script>

    <script src="/static/js/gsap.min.js" defer></script>
    <script src="/static/js/animations.js" defer></script>
    <script src="/static/js/app.js" defer></script>



    <?php require_once ROOT . "/config/_.php"; ?>

</head>

<body class="bg-(--pure-eggshell)">
    <header class="py-6">
        <?php require ROOT . "/views/components/__header-desktop.php" ?>
        <?php require ROOT . "/views/components/__header-mobile.php" ?>
    </header>

    <main class="max-w-7xl mx-auto px-4 my-10 ">