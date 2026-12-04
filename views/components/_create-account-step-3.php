<ul class="flex gap-16 mx-24 mt-8 mb-2">
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-4 py-2 text-(--pure-eggshell) rounded-full font-bold">1</p>
        <p class="text-(--light-blackbean)">Virksomhedsoplysninger</p>
    </li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">2</p>
        <p class="text-(--light-blackbean)">Kontoplysninger</p>
    </li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--pure-sea) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">3</p>
        <p class="font-medium">Bekræft email</p>
    </li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">4</p>
        <p class="text-(--light-blackbean)">Ansøgning sendt</p>
    </li>
</ul>
<form id="form" class="form-ledstrip" mix-post="/api/create-account-step-3">
    <section class="py-6 px-24">
        <div id="toast"></div>
        <div class="formparent max-w-lg m-auto">
            <p>Vi har sendt en e-mail med bekræftelseskoden til <?php _($_SESSION["verify_user_email"] ?? "din e-mail"); ?></p>
            <div class="formgroup">
                <label for="user_verify_code">Bekræftelseskode</label>
                <input required id="user_verify_code" name="user_verify_code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" title="Koden er 6 cifre" placeholder="123456" value="">
            </div>

        </div>
        <div class="grid grid-cols-2 gap-8">
            <div class="flex flex-col gap-4">
                <button type="button" class="cta-secondary w-full">Tilbage</button>
                <a class="hyperlink " href="/log-ind">Eller log ind på eksisterende bruger</a>
            </div>
            <div>
                <button class=" cta-primary w-full">Bekræft konto</button>
            </div>
        </div>



    </section>
</form>