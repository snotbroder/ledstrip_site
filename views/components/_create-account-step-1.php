<ul class="grid gap-2 mx-2 md:grid-cols-2 md:mx-8 lg:flex lg:items-center lg:gap-4 lg:mx-24 mt-8 mb-2">
    <li class="flex gap-2 items-center">
        <p class="bg-(--pure-sea) px-4 py-2 text-(--pure-eggshell) rounded-full font-bold">1</p>
        <p class="font-medium">Virksomhedsoplysninger</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">2</p>
        <p class="text-(--light-blackbean)">Kontoplysninger</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">3</p>
        <p class="text-(--light-blackbean)">Bekræft email</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">4</p>
        <p class="text-(--light-blackbean)">Ansøgning sendt</p>
    </li>
</ul>
<form id="form" class="form-ledstrip" mix-post="/api/create-account-step-1">

    <section class="py-6 px-2 md:px-8 lg:px-24">
        <div id="toast"></div>
        <section class="grid md:grid-cols-2 md:gap-4">
            <div class="formparent">
                <!-- Name: shows a suggestion under the field. CVR: fills in the other fields right away -->
                <div class="formgroup relative">
                    <label for="company_name">Virksomhedsnavn</label>
                    <input required id="company_name" name="company_name" type="text" autocomplete="off" maxlength="100" placeholder="Virksomhed ApS" value="" mix-post="/api/cvr-lookup" mix-change>
                    <!-- Filled by the API, same dropdown style as the header search -->
                    <div id="cvr-search-results" class="absolute z-10 top-full left-0 right-0 mt-1 flex flex-col bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md shadow-md overflow-hidden empty:hidden"></div>
                </div>
                <div class="formgroup">
                    <label for="company_cvr">CVR nr.</label>
                    <input required id="company_cvr" name="company_cvr" type="text" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" title="CVR nr. skal være 8 cifre" placeholder="12345678" value="" mix-post="/api/cvr-lookup" mix-change mix-validate="^[0-9]{8}$">
                </div>
                <div class="formgroup">
                    <label for="user_name">Dit fulde navn</label>
                    <input required id="user_name" name="user_name" type="text" maxlength="100" placeholder="fx. John Åge Hansen" value="">
                </div>
            </div>
            <div class="formparent">
                <div class="formgroup">
                    <label for="user_phone">Dit telefonnummer</label>
                    <div class="flex gap-2 items-center">
                        <p class="font-medium">+</p>
                        <input class="w-12" required id="user_phone_prefix" name="user_phone_prefix" type="tel" inputmode="numeric" pattern="[0-9]{1,4}" maxlength="4" title="Landekode, fx. 45" placeholder="45" value="">
                        <input class="w-full" required id="user_phone" name="user_phone" type="tel" inputmode="numeric" pattern="[0-9]{4,15}" maxlength="15" title="Telefonnummer, kun cifre" placeholder="87654321" value="">
                    </div>
                </div>
                <!-- Disabled: the address is filled in from the CVR register -->
                <div class="formgroup">
                    <label for="company_address">Virksomhedsaddresse</label>
                    <input disabled id="company_address" type="text" placeholder="Hentes fra CVR-registret" value="">
                </div>
                <div class="formgroup">
                    <label for="company_city">By og postnummer</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input disabled class="col-span-2" id="company_city" type="text" placeholder="" value="">
                        <input disabled class="col-start-3" id="company_postal" type="text" placeholder="" value="">
                    </div>
                </div>
            </div>
        </section>
        <div class="grid md:grid-cols-2 gap-8">
            <div>

            </div>
            <div class="flex flex-col gap-4">
                <button class="cta-primary w-full">Næste side</button>
                <a class="hyperlink " href="/log-ind">Eller log ind på eksisterende bruger</a>
            </div>
        </div>
    </section>
</form>