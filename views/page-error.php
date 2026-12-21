<?php
http_response_code(404);
$title = $title ?? "Siden blev ikke fundet";
require_once ROOT . "/views/components/_header.php"; ?>


<section class="full-bleed py-8 -mt-8">
    <h1 class="font-bungee text-(--light-eggshell)">Siden blev ikke fundet</h1>
</section>
<section class="mb-[50%]">
    <h2 class="font-sora text-(--darkened-blackbean) mt-12">Vi fandt desværre ikke siden du ledte efter</h2>
    <p class="my-4">Siden er måske blevet fjernet eller produktet findes ikke længere. Prøv at søge igen. (Error: 404)</p>
    <p class="">Hvis du mener dette er en fejl, så <a class="hyperlink" href="/kontakt-os">kontakt os her</a>.</p>

</section>



<?php
require_once ROOT . "/views/components/_footer.php";
