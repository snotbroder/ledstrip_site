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
                <h5>Virksomhed</h5>
                <div class="formgroup">
                    <label for="company_cvr">CVR nr.</label>
                    <input required id="company_cvr" name="company_cvr" type="text" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" title="CVR nr. skal være 8 cifre" placeholder="Søg..." value="" mix-post="/api/cvr-lookup" mix-change mix-validate="^([0-9]{8})?$">
                </div>
                <!-- Filled with the company from the CVR register -->
                <div id="cvr-company" class="flex flex-col gap-1 bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md p-3">
                    <p class="small text-(--pure-blackbean)">Skriv dit CVR nr., så henter vi virksomhedens navn og adresse</p>
                    <p class="small text-(--pure-blackbean) mt-2"><span class="text-(--pure-sea) font-medium">OBS!</span> Du kan ikke søge efter P-enheder</p>
                </div>
            </div>
            <div class="formparent">
                <h5>Kontaktperson</h5>
                <div class="formgroup">
                    <label for="user_name">Dit fulde navn</label>
                    <input required id="user_name" name="user_name" type="text" maxlength="100" placeholder="fx. John Åge Hansen" value="">
                </div>
                <div class="formgroup">
                    <label for="user_phone">Dit telefonnummer</label>
                    <div class="flex gap-2 items-center">
                        <p class="font-medium">+</p>
                        <input class="w-12" required id="user_phone_prefix" name="user_phone_prefix" type="tel" inputmode="numeric" pattern="[0-9]{1,4}" maxlength="4" title="Landekode, fx. 45" placeholder="45" value="">
                        <input class="w-full" required id="user_phone" name="user_phone" type="tel" inputmode="numeric" pattern="[0-9]{4,15}" maxlength="15" title="Telefonnummer, kun cifre" placeholder="87654321" value="">
                    </div>
                </div>
            </div>
        </section>
        <div class="grid md:grid-cols-2 gap-4">
            <div>

            </div>
            <div class="flex flex-col gap-4">
                <button class="cta-primary w-full" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Næste side">Næste side</button>
                <a class="hyperlink " href="/log-ind">Eller log ind på eksisterende bruger</a>
            </div>
        </div>
    </section>
</form>