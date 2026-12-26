<ul class="grid gap-2 mx-2 md:grid-cols-2 md:mx-8 lg:flex lg:items-center lg:gap-4 lg:mx-24 mt-8 mb-2">
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-4 py-2 text-(--pure-eggshell) rounded-full font-bold">1</p>
        <p class="text-(--light-blackbean)">Brugeroplysninger</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--pure-sea) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">2</p>
        <p class="font-medium">Bekræftelseskode</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
</ul>
<form id="form" class="form-ledstrip" mix-post="/api/login-account-step-2">
    <section class="py-6 px-2 md:px-8 lg:px-24">
        <div id="toast"></div>
        <div class="formparent max-w-lg m-auto">
            <h5>Indtast din login-kode</h5>
            <p>Vi har sendt en e-mail med en kode til <?php _esc($_SESSION["login_user_email"] ?? "din e-mail"); ?>. Koden virker i 10 minutter.</p>
            <div class="formgroup">
                <label for="user_verify_code">Bekræftelseskode</label>
                <input required id="user_verify_code" name="user_verify_code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" title="Koden er 6 cifre" placeholder="******" value="">
            </div>
            <button type="button" class="hyperlink w-fit" mix-post="/api/login-account-resend-code">Send en ny kode</button>
        </div>

        <div class="m-auto max-w-lg flex flex-col gap-4">
            <button class=" cta-primary w-full" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Log ind">Log ind</button>
            <a class="hyperlink " href="/opret-bruger">Eller opret ny bruger</a>
        </div>

    </section>
</form>