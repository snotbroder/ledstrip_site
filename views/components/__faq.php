<?php
$faq = [
    "Hvordan betaler jeg for min ordre?" => "Når vi bekræfter og gør klar til afhentning eller forsendelse, sender vi en faktura for de bestilte vare. Herefter har du 14 dage til at betale på kontunummeret skrevet på fakturaen.",
    "Kan jeg betale med et betalingskort?" => "Nej, du kan ikke gennemføre en ordre med et betalingskort. Se hvordan vore betaling fungerer under 'Hvordan betaler jeg for min ordre?'",
    "Hvornår bliver min ordre sendt?" => "Det tager typisk under et døgn før din ordre er klar til afhentning - så længe vi har alle komponenter på lager. Hvis du vælger post som leveringsmetode, skal du være opmærksom på, at dette kan tage længere tid. I nogle tilfælde og travle perioder kan det tage op til 5 dage for levering.",
    "Hvad koster levering med GLS?" => "Levering med GLS koster " . delivery_gls_price . " kr.",
    "Kan jeg returnere et produkt?" => "Du kan altid reklamere over et modtaget produkt der er defekt, så længe du ikke har brugt produktet.",
    "Kan jeg bestille mere end " . cart_max_quantity . " stk. af samme vare?" => "Du kan ringe til os, eller skrive en e-mail for at foretage specielbestillinger.",
    "Den ønskede vare er ikke på lager" => "Du kan ringe til os, eller skrive en e-mail for at foretage specialbestillinger. Vær opmærksom på at disse kan tage længere tid afhængigt af antal produkter og hvilken type.",
];
?>

<section class="fade-up flex flex-col gap-2">
    <h4 class="font-sora text-(--darkened-blackbean) mb-2">Ofte stillede spørgsmål</h4>

    <?php foreach ($faq as $question => $answer): ?>
        <details class="group bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md">
            <summary class="flex justify-between items-center gap-4 p-4 cursor-pointer list-none font-sora font-semibold text-(--darkened-blackbean) [&::-webkit-details-marker]:hidden">
                <?php _esc($question) ?>
                <span class="text-xl -rotate-45 leading-none transition-transform group-open:rotate-0" aria-hidden="true"><img class="w-4 h-4" src="/static/assets/icons/xmark-darkened-blackbean.svg" alt=""></span>
            </summary>
            <p class="px-4 pb-4 text-(--pure-blackbean)"><?php _esc($answer) ?></p>
        </details>
    <?php endforeach; ?>
</section>