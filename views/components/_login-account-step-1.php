<ul class="grid gap-2 mx-2 md:grid-cols-2 md:mx-8 lg:flex lg:items-center lg:gap-4 lg:mx-24 mt-8 mb-2">
    <li class="flex gap-2 items-center">
        <p class="bg-(--pure-sea) px-4 py-2 text-(--pure-eggshell) rounded-full font-bold">1</p>
        <p class="font-medium">Brugeroplysninger</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold">2</p>
        <p class="text-(--light-blackbean)">Bekræftelseskode</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
</ul>
<form id="form" class="form-ledstrip" mix-post="/api/login-account-step-1">
    <section class="py-6 px-2 md:px-8 lg:px-24">
        <div id="toast"></div>
        <div class="formparent max-w-lg m-auto">
            <div class="formgroup">
                <label for="user_email">E-mail</label>
                <input required id="user_email" name="user_email" type="email" maxlength="100" placeholder="john@email.com" value="">
            </div>
            <div class="formgroup">
                <label for="user_password">Kodeord</label>
                <input required id="user_password" name="user_password" type="password" maxlength="100" title="Mindst 8 tegn, 2 tal, 1 stort bogstav og 1 specialtegn" placeholder="********" value="">
            </div>

            <div class="flex gap-1 flex-col">
                <p>Kodeord skal som minimum indholde:</p>
                <ul class="list-disc text-(--pure-blackbean) mx-4.5">
                    <li>
                        <p>8 tegn</p>
                    </li>
                    <li>
                        <p>2 tal</p>
                    </li>
                    <li>
                        <p>1 stort bogstav</p>
                    </li>
                    <li>
                        <p>1 specialtegn</p>
                    </li>
                </ul>
            </div>
        </div>

        <div class="m-auto max-w-lg flex flex-col gap-4">
            <button class=" cta-primary w-full" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Næste side">Næste side</button>
            <a class="hyperlink " href="/opret-bruger">Eller opret ny bruger</a>
        </div>

    </section>
</form>