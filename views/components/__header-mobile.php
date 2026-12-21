<div class="md:hidden px-4">
    <div class="flex justify-between items-center gap-6">
        <a href="/">
            <img class="w-48" src="/static/assets/ledstrip-logo.svg" alt="Ledstrip Logo">
        </a>

        <button id="mobile-menu-button" type="button" class="p-2 cursor-pointer"
            aria-label="Åbn menu" aria-expanded="false" aria-controls="mobile-menu" onclick="toggle_mobile_menu()">
            <img class="w-10" src="/static/assets/icons/burgermenu-icon-darkened-blackbean.svg" alt="">
        </button>
    </div>

    <form mix-post="/api/search-products-header" mix-delay="300" class="relative mt-4">
        <input class="h-10 w-full" oninput="this.form.requestSubmit()" name="search" type="text" autocomplete="off" maxlength="<?php _(search_max) ?>" placeholder="Søg..." aria-label="Søg">
        <!-- Filled by the API, search results -->
        <div class="header-search-results absolute z-10 top-full left-0 right-0 mt-1 flex flex-col bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md shadow-md overflow-hidden empty:hidden"></div>
    </form>

    <div id="mobile-menu" class="hidden overflow-hidden">
        <div class="flex flex-col gap-6 pt-6 pb-4">
            <nav>
                <ul class="flex flex-col gap-4">
                    <li><a class="nav-link font-sora text-darkened-blackbean font-medium <?= ($active ?? '') === 'index' ? 'active' : '' ?>" href="/">Katalog</a></li>
                    <li><a class="nav-link font-sora text-darkened-blackbean font-medium <?= ($active ?? '') === 'kontakt' ? 'active' : '' ?>" href="/kontakt-os">Kontakt os</a></li>
                    <?php if (isset($_SESSION["user"])) : ?>
                        <li><a class="nav-link font-sora text-darkened-blackbean font-medium <?= ($active ?? '') === 'konto' ? 'active' : '' ?>" href="/konto">Min konto</a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <?php if (isset($_SESSION["user"])) : ?>
                <div class="flex gap-6">
                    <a class="cta-primary cta-icon-rounded relative" href="/kurv" aria-label="Gå til kurv">
                        <img src="/static/assets/icons/cart-pure-eggshell.svg" alt="">
                        <!-- Cart amount gets async updates -->
                        <span class="header-cart-count">
                            <?php require ROOT . "/views/components/__cart-count.php" ?>
                        </span>
                    </a>
                    <a href="/konto" class="block size-12 rounded-full overflow-hidden" aria-label="Gå til konto">
                        <img class="w-full h-full object-cover" src="<?php _($_SESSION["user"]["user_avatar_path"]) ?>" alt="">
                    </a>
                </div>

                <div class="flex flex-col gap-4 p-4 bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md">
                    <p class="small text-(--pure-blackbean) truncate max-w-[30ch]">Hej <?php _($_SESSION["user"]["user_first_name"]) ?> (<?php _($_SESSION["user"]["company_name"]) ?>)</p>
                    <a class="hyperlink" href="/konto">Min konto</a>
                    <?php if (_is_employee()) : ?>
                        <a class="cta-primary w-full text-center" href="/dashboard">Til dashboard</a>
                    <?php endif; ?>
                    <button type="button" class="cta-secondary w-full" mix-post="/api/logout">Log ud</button>
                </div>
            <?php else : ?>
                <div class="flex gap-8 items-center justify-between">
                    <a class="cta-primary" href="/log-ind">Log ind</a>
                    <a class="hyperlink" href="/opret-bruger">Opret bruger</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggle_mobile_menu() {
        const menu = document.querySelector("#mobile-menu");
        const button = document.querySelector("#mobile-menu-button");
        const is_open = button.getAttribute("aria-expanded") === "true";
        button.setAttribute("aria-expanded", !is_open);
        button.setAttribute("aria-label", is_open ? "Åbn menu" : "Luk menu");

        slide_toggle(menu, !is_open);
    }
</script>
