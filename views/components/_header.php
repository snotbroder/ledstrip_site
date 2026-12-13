<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledstrip | <?= $title ?? '' ?></title>
    <link href="/static/css/output.css" rel="stylesheet">
    <link href="/static/css/styles.css" rel="stylesheet">
    <link rel="shortcut icon" href="/static/assets/favicon.png" type="image/x-icon" />


    <script src="/static/js/mixhtml.js" defer></script>


    <?php require_once ROOT . "/config/_.php"; ?>

</head>

<body class="bg-(--pure-eggshell)">
    <header class="py-4">
        <!-- One row that wraps: logo + burger on top, the menu wraps onto the next line(s) -->
        <div class="flex flex-wrap justify-between items-center gap-x-6 gap-y-4 max-w-7xl mx-auto px-4">
            <a href="/">
                <img class="w-48 md:w-90" src="/static/assets/ledstrip-logo.svg" alt="Ledstrip Logo">
            </a>

            <!-- Burger button -->
            <button id="header-menu-button" type="button" class="md:hidden p-2 cursor-pointer"
                aria-label="Åbn menu" aria-expanded="false" aria-controls="header-menu" onclick="toggle_header_menu()">
                <img class="w-10" src="/static/assets/icons/burgermenu-icon-darkened-blackbean.svg" alt="Burgermenu icon">
            </button>
            <div id="header-menu" class="hidden w-full flex-col gap-6 pb-4 md:contents">
                <div class="flex flex-col md:flex-row gap-4 md:gap-6 md:items-center">
                    <form id="header-search" mix-post="/api/search-products-header" mix-delay="300" class="relative my-1 w-full md:w-auto">
                        <label class="hidden" for="header-search-input">Search</label>
                        <input class="h-10 w-full" oninput="this.form.requestSubmit()" id="header-search-input" name="search" type="text" autocomplete="off" maxlength="<?php _(search_max) ?>" placeholder="Søg...">
                        <!-- Filled by the API -->
                        <div id="header-search-results" class="absolute z-10 top-full left-0 right-0 mt-1 flex flex-col bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md shadow-md overflow-hidden empty:hidden"></div>
                    </form>
                    <?php if (isset($_SESSION["user"])) : ?>
                        <?php
                        // Max 50 characters, longer greetings are cut and get "..." 
                        $person_and_company = $_SESSION["user"]["user_first_name"] . " (" . $_SESSION["user"]["company_name"] . ")";
                        if (mb_strlen($person_and_company) > 50) {
                            $person_and_company = mb_substr($person_and_company, 0, 30) . "...";
                        }
                        ?>
                        <a class="cta-primary cta-icon-rounded relative group/cart" href="/kurv" aria-label="Gå til kurv">

                            <img class="group-hover/cart:hidden" src="/static/assets/icons/cart-pure-eggshell.svg" alt="">
                            <img class="hidden group-hover/cart:block" src="/static/assets/icons/cart-darkened-blackbean.svg" alt="">
                            <!-- The cart API calls update this, so the number changes without reloading -->
                            <span id="header-cart-count">
                                <?php require ROOT . "/views/components/__cart-count.php" ?>
                            </span>
                        </a>

                        <!-- Account button, the menu below it shows on hover (always shown in the mobile menu) -->
                        <div class="relative group/account">
                            <a href="/konto" class="block size-12 rounded-full overflow-hidden " aria-label="Gå til konto">
                                <img class="w-full h-full object-cover hover:grayscale" src="<?php _($_SESSION["user"]["user_avatar_path"]) ?>" alt="">
                            </a>
                            <!-- Got help from Claude: pt-2 instead of mt-2, so the hover doesn't stop in the gap between the button and the menu -->
                            <div class="flex flex-col pt-2 md:hidden md:absolute md:right-0 md:top-full md:z-20 md:group-hover/account:flex md:group-focus-within/account:flex">
                                <div class="flex flex-col gap-4 p-4 min-w-48 bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md md:shadow-md">
                                    <p class="small text-(--pure-blackbean)">Hej <?php _($person_and_company); ?></p>
                                    <a class="hyperlink" href="/konto">Min konto</a>
                                    <?php if ($_SESSION["user"]["user_authority"] >= user_authority_employee) : ?>
                                        <a class="cta-primary w-full text-center" href="/dashboard">Til dashboard</a>
                                    <?php endif; ?>
                                    <button type="button" class="cta-secondary w-full" mix-post="/api/logout">Log ud</button>
                                </div>
                            </div>
                        </div>
                    <?php else : ?>
                        <a href="/opret-bruger">Opret bruger</a>
                        <a href="/log-ind">Log ind</a>
                    <?php endif; ?>
                </div>

                <!-- w-full: always gets its own line under the logo row -->
                <nav class="w-full md:py-2">
                    <ul class="flex flex-col md:flex-row gap-4 md:gap-9 md:items-center">
                        <li class="font-sora text-darkened-blackbean font-medium"><a href="/">Led-strips</a></li>
                        <li class="hidden md:block text-(--light-blackbean)">|</li>
                        <li class="font-sora text-darkened-blackbean font-medium"><a href="/">Controllers</a></li>
                        <li class="hidden md:block text-(--light-blackbean)">|</li>
                        <li class="font-sora text-darkened-blackbean font-medium"><a href="/">Beslag og montering</a></li>
                        <li class="hidden md:block text-(--light-blackbean)">|</li>
                        <li class="font-sora text-darkened-blackbean font-medium"><a href="/">Kontakt os</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <script>
        //Burgermenu logic
        function toggle_header_menu() {
            const menu = document.querySelector("#header-menu");
            const button = document.querySelector("#header-menu-button");
            const is_open = menu.classList.toggle("flex");
            menu.classList.toggle("hidden", !is_open);
            button.setAttribute("aria-expanded", is_open);
            button.setAttribute("aria-label", is_open ? "Luk menu" : "Åbn menu");
        }
    </script>

    <main class="max-w-7xl mx-auto px-4 my-10 ">