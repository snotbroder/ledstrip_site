</main>
<footer class="bg-(--darkened-sea) w-full py-10 ">
    <section class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <p class="font-bungee text-(--light-eggshell)! text-4xl!">Ledstrip</p>
            <ul class="flex gap-8 flex-wrap">
                <li><a href="/?type=ledstrip" class="text-(--light-eggshell) font-sora font-normal text-sm">Led-strips</a></li>
                <li><a href="/?type=controller" class="text-(--light-eggshell) font-sora font-normal text-sm">Controllere</a></li>
                <li><a href="/?type=beslag-og-montering" class="text-(--light-eggshell) font-sora font-normal text-sm">Beslag og montering</a></li>
                <li><a href="/kontakt-os" class="text-(--light-eggshell) font-sora font-normal text-sm">Kontakt os</a></li>
            </ul>
        </div>
    </section>
    <section class="max-w-7xl mx-auto px-4 mt-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-10">
            <div class="flex gap-4 md:gap-10 flex-col md:flex-row">
                <p class="xsmall font-sora text-(--light-eggshell)!">CVR: 41257075</p>
                <p class="xsmall font-sora text-(--light-eggshell)!">Sorgenfri Torv 25, 2830 Virum</p>
            </div>
            <div class="flex gap-4 md:gap-10 flex-col md:flex-row">
                <p class="xsmall font-sora text-(--light-eggshell)!">Handelsbetingelser</p>
                <p class="xsmall font-sora text-(--light-eggshell)!">Privatlivspolitik (GDPR)</p>
                <!-- Developer quick login, only shown when APP_ENV=development in .env -->
                <?php if (getenv("APP_ENV") === "development") : ?>
                    <button type="button" class="xsmall font-sora text-(--light-eggshell)! underline cursor-pointer w-fit" mix-post="/api/dev-login">Dev login</button>
                <?php endif; ?>
            </div>

        </div>
    </section>
</footer>