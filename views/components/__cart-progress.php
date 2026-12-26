<?php

/** @var int $cart_step (the step the user is on) */

// Classes for the step number and the step text
$active_number = "bg-(--pure-sea) px-4 py-2 text-(--pure-eggshell) rounded-full font-bold";
$inactive_number = "bg-(--light-blackbean) px-3.75 py-2 text-(--pure-eggshell) rounded-full font-bold";
$active_text = "font-medium";
$inactive_text = "text-(--light-blackbean)";
?>

<!-- Progress bar -->
<ul class="grid gap-2 mx-2 md:grid-cols-2 lg:flex lg:items-center lg:gap-4 mt-8 mb-2">
    <li class="flex gap-2 items-center">
        <p class="<?php _esc($cart_step === 1 ? $active_number : $inactive_number) ?>">1</p>
        <p class="<?php _esc($cart_step === 1 ? $active_text : $inactive_text) ?>">Se kurv</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="<?php _esc($cart_step === 2 ? $active_number : $inactive_number) ?>">2</p>
        <p class="<?php _esc($cart_step === 2 ? $active_text : $inactive_text) ?>">Leveringsmetode</p>
    </li>
    <li class="hidden lg:block flex-1 h-px bg-(--light-blackbean)" aria-hidden="true"></li>
    <li class="flex gap-2 items-center">
        <p class="<?php _esc($cart_step === 3 ? $active_number : $inactive_number) ?>">3</p>
        <p class="<?php _esc($cart_step === 3 ? $active_text : $inactive_text) ?>">Ordre gennemført</p>
    </li>
</ul>
