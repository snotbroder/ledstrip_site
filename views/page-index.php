<?php
$title = "Hjem";
$active = "index";
require_once ROOT . "/views/components/_header.php";
require_once ROOT . "/controllers/api-get-products.php"
?>


<section class="full-bleed py-8">
    <h1 class="font-bungee text-(--light-eggshell)">Vores katalog</h1>
    <p class="text-(--light-eggshell) mt-4">Find produkter efter spænding, IP-klasse, lysfarve og længde. Se også specifikationer om vores controllere.</p>
</section>
<form mix-get="/api-search?filter=" class="flex gap-8">
    <input name="type" id="type" type="radio" value="alle_produkter">
    <label for="type">Alle produkter</label>
    </input>
    <input name="type" id="type" type="radio" value="ledstrips">
    <label for="type">LED-strips</label>
    </input>
    <input name="type" id="type" type="radio" value="controllere">
    <label for="type">Controllere</label>
    </input>
    <input name="type" id="type" type="radio" value="beslag_montering">
    <label for="type">Beslag og montering</label>
    </input>
</form>
<section class="grid gap-4 grid-cols-1 lg:grid-cols-4">
    <section class="border border-b-[1.5px] border-(--darkened-eggshell) rounded-md">
        <div class="bg-(--darkened-blackbean) p-6 rounded-t-md">
            <h5 class="font-bungee text-(--pure-eggshell)">Filter</h5>
            <p class="small text-(--pure-eggshell) mt-1">Ingen filtre valgt</p>
        </div>
        <p>Text</p>
    </section>

    <section class="lg:col-start-2 lg:col-end-5">
        <div class="flex justify-between items-center">
            <h2 class="font-bungee text-(--darkened-blackbean)">Alle produkter</h2>
            <p class=" text-(--pure-blackbean)">5 produkter</p>
        </div>
        <form mix-post="" class="my-4">
            <label class="hidden" for="search">Search</label>
            <input class="h-10 w-full lg:max-w-lg" id="search" name="search" type="text" placeholder="Søg på produktnavn, varenummer eller specifikation">
        </form>
        <section class="flex flex-col gap-4  md:gap-0 md:border-[1.5px] md:border-(--darkened-eggshell) md:rounded-md md:overflow-hidden md:bg-(--light-eggshell)">

            <div class="hidden md:grid md:grid-cols-[4fr_1fr_1fr_2fr_1fr_1fr_2fr] gap-x-4 px-6 py-4 bg-(--pure-eggshell) border-b-[1.5px] border-(--darkened-eggshell)">
                <p class="small font-semibold">Produkt</p>
                <p class="small font-semibold">Længde</p>
                <p class="small font-semibold">Spænding</p>
                <p class="small font-semibold">Lysfarve</p>
                <p class="small font-semibold">IP</p>
                <p class="small font-semibold">Effekt</p>
                <p class="small font-semibold">Detaljer</p>
            </div>
            <?php foreach ($products as $product):
                require ROOT . "/views/components/__product_card.php";
            endforeach; ?>
        </section>
    </section>

</section>
<?php
require_once ROOT . "/views/components/_footer.php";
