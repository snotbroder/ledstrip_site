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
                <div class="formgroup">
                    <label for="company_name">Virksomhedsnavn</label>
                    <input required id="company_name" name="company_name" type="text" maxlength="100" placeholder="Virksomhed ApS" value="">
                </div>
                <div class="formgroup">
                    <label for="company_cvr">CVR nr.</label>
                    <input required id="company_cvr" name="company_cvr" type="text" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" title="CVR nr. skal være 8 cifre" placeholder="12345678" value="">
                </div>
                <div class="formgroup">
                    <label for="company_person_name">Fuldt navn på kontaktperson</label>
                    <input required id="company_person_name" name="company_person_name" type="text" maxlength="100" placeholder="fx. John Åge Hansen" value="">
                </div>
            </div>
            <div class="formparent">
                <div class="formgroup">
                    <label for="company_person_phone">Telefonnummer på kontaktperson</label>
                    <div class="flex gap-2 items-center">
                        <p class="font-medium">+</p>
                        <input class="w-12" required id="company_phone_person_prefix" name="company_phone_person_prefix" type="tel" inputmode="numeric" pattern="[0-9]{1,4}" maxlength="4" title="Landekode, fx. 45" placeholder="45" value="">
                        <input class="w-full" required id="company_person_phone" name="company_person_phone" type="tel" inputmode="numeric" pattern="[0-9]{4,15}" maxlength="15" title="Telefonnummer, kun cifre" placeholder="87654321" value="">
                    </div>
                </div>
                <div class="formgroup">
                    <label for="company_address">Virksomhedsaddresse</label>
                    <input required id="company_address" name="company_address" type="text" maxlength="100" placeholder="" value="">
                </div>

                <div class="formgroup">
                    <label for="company_city">By og postnummer</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input class="col-span-2" required id="company_city" name="company_city" type="text" maxlength="100" placeholder="" value="">
                        <input class="col-start-3" required id="company_postal" name="company_postal" type="text" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" title="Postnummer skal være 4 cifre" placeholder="" value="">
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