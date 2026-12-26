<?php
$title = "Kontakt os";
$active = "kontakt";
require_once ROOT . "/views/components/_header.php";
?>

<section class="full-bleed py-8 -mt-8">
    <?php $breadcrumb_light = true;
    require_once ROOT . "/views/components/__breadcrumb.php" ?>
    <h1 class="font-bungee text-(--light-eggshell)">Kontakt os</h1>
</section>

<div class="fade-up grid gap-6 my-6 lg:grid-cols-3 lg:items-start">
    <!-- This is just for mockup purposes, nothing actually happens -->
    <form class="form-ledstrip lg:col-span-2" data-mockup-form>
        <div class="formparent">
            <div class="formgroup">
                <label for="contact_from">Din e-mail</label>
                <?php if (isset($_SESSION["user"])) : ?>
                    <input disabled id="contact_from" type="email" value="<?php _esc($_SESSION["user"]["user_email"]) ?>">
                <?php else : ?>
                    <input required id="contact_from" name="contact_from" type="email" maxlength="50" placeholder="john@email.com">
                <?php endif ?>
            </div>
            <div class="formgroup">
                <label for="contact_to">Send til</label>
                <select required id="contact_to" name="contact_to">
                    <!-- For safety measures I still have the contact_emails come from the backend lol -->
                    <?php foreach (contact_emails as $email => $label) { ?>
                        <option value="<?php _esc($email) ?>"><?php _esc($label) ?> (<?php _esc($email) ?>)</option>
                    <?php } ?>
                </select>
            </div>
            <div class="formgroup">
                <label for="contact_title">Emne</label>
                <input required id="contact_title" name="contact_title" type="text" maxlength="100" placeholder="fx. Spørgsmål til min ordre">
            </div>
            <div class="formgroup">
                <label for="contact_message">Besked</label>
                <textarea required id="contact_message" name="contact_message" rows="8" maxlength="2000" placeholder="Skriv din besked her"></textarea>
            </div>
        </div>
        <button class="cta-primary w-full">Send besked</button>
    </form>

    <section class="bg-(--light-eggshell) rounded-md border border-(--darkened-eggshell) p-6 flex flex-col gap-4 lg:order-first">
        <div>
            <p class="font-medium text-xl">Telefon</p>
            <a class="hyperlink" href="tel:+4557393323">+45 57 39 33 23</a>
        </div>
        <div>
            <p class="font-medium text-xl">Åbningstider</p>
            <p>Mandag - torsdag: 9.00 - 17.00</p>
            <p>Fredag: 9.00 - 16.00</p>
            <p>Weekend: Lukket</p>
        </div>
        <div>
            <p class="font-medium text-xl">E-mail</p>
            <p>Produkter, ordrer og konto:</p>
            <a class="hyperlink" href="mailto:kundeservice@ledstrip.dk">kundeservice@ledstrip.dk</a>
            <p class="mt-2">Faktura og betaling:</p>
            <a class="hyperlink" href="mailto:invoice@ledstrip.dk">invoice@ledstrip.dk</a>
        </div>
        <div>
            <p class="font-medium text-xl">Adresse</p>
            <p><?php _esc(delivery_pickup_address) ?></p>
        </div>
        <div>
            <p class="font-medium text-xl">CVR nr.</p>
            <p>41257075</p>
        </div>
    </section>
</div>

<?php require_once ROOT . "/views/components/__faq.php" ?>

<?php
require_once ROOT . "/views/components/_footer.php";
