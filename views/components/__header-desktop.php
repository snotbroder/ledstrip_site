<div class="hidden md:flex flex-col gap-4 max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center gap-6">
        <a href="/">
            <img class="w-60 lg:w-90" src="/static/assets/ledstrip-logo.svg" alt="Ledstrip Logo">
        </a>

        <div class="flex gap-4 items-center">
            <form mix-post="/api/search-products-header" mix-delay="300" class="relative my-1">
                <input class="h-10 w-full" oninput="this.form.requestSubmit()" name="search" type="text" autocomplete="off" maxlength="<?php _(search_max) ?>" placeholder="Søg..." aria-label="Søg">
                <!-- Filled by the API, search results -->
                <div class="header-search-results absolute z-10 top-full left-0 right-0 mt-1 flex flex-col bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md shadow-md overflow-hidden empty:hidden"></div>
            </form>

            <?php if (isset($_SESSION["user"])) : ?>
                <a class="cta-primary cta-icon-rounded relative group/cart" href="/kurv" aria-label="Gå til kurv">
                    <img class="group-hover/cart:hidden" src="/static/assets/icons/cart-pure-eggshell.svg" alt="">
                    <img class="hidden group-hover/cart:block" src="/static/assets/icons/cart-darkened-blackbean.svg" alt="">
                    <!-- Cart amount gets async updates -->
                    <span class="header-cart-count">
                        <?php require ROOT . "/views/components/__cart-count.php" ?>
                    </span>
                </a>

                <div class="relative group/account">
                    <a href="/konto" class="relative block size-12 rounded-full overflow-hidden" aria-label="Gå til konto">
                        <img class="w-full h-full object-cover" src="<?php _($_SESSION["user"]["user_avatar_path"]) ?>" alt="">
                        <img class="absolute inset-0 w-full h-full object-cover bg-(--darkened-eggshell) opacity-0 transition-opacity group-hover/account:opacity-100" src="/static/assets/icons/user-avatar-darkened-blackbean.png" alt="">
                    </a>
                    <!-- Got help from Claude: pt-2 instead of mt-2, so the hover doesn't stop in the gap between the button and the menu -->
                    <div class="hidden absolute right-0 top-full z-20 pt-2 group-hover/account:block group-focus-within/account:block">
                        <div class="flex flex-col gap-4 p-4 min-w-48 bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md shadow-md">
                            <p class="small text-(--pure-blackbean) truncate max-w-[30ch]">Hej <?php _($_SESSION["user"]["user_first_name"]) ?> (<?php _($_SESSION["user"]["company_name"]) ?>)</p>
                            <a class="hyperlink" href="/konto">Min konto</a>
                            <?php if (_is_employee()) : ?>
                                <a class="cta-primary w-full text-center" href="/dashboard">Til dashboard</a>
                            <?php endif; ?>
                            <button type="button" class="cta-secondary w-full" mix-post="/api/logout">Log ud</button>
                        </div>
                    </div>
                </div>
            <?php else : ?>
                <div class="flex gap-8 items-center whitespace-nowrap">
                    <a class="hyperlink" href="/opret-bruger">Opret bruger</a>
                    <a class="cta-primary" href="/log-ind">Log ind</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <nav class="py-2">
        <ul class="flex gap-6 items-center">
            <li><a class="nav-link font-sora text-darkened-blackbean font-medium <?= ($active ?? '') === 'index' ? 'active' : '' ?>" href="/">Katalog</a></li>
            <li class="text-(--light-blackbean)">|</li>
            <li><a class="nav-link font-sora text-darkened-blackbean font-medium <?= ($active ?? '') === 'kontakt' ? 'active' : '' ?>" href="/kontakt-os">Kontakt os</a></li>
            <?php if (isset($_SESSION["user"])) : ?>
                <li class="text-(--light-blackbean)">|</li>
                <li><a class="nav-link font-sora text-darkened-blackbean font-medium <?= ($active ?? '') === 'konto' ? 'active' : '' ?>" href="/konto">Min konto</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>