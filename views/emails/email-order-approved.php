<?php

/** @var string $first_name **/
/** @var string $order_number **/
/** @var string $shipping_method ("pickup" or "gls") **/
/** @var string $formatted_total **/ ?>

<div style="font-family: sans-serif; max-width: 500px;">
    <h1 style="font-size: 22px;">Din ordre #<?php echo htmlspecialchars($order_number); ?> er klar</h1>
    <p style="font-size: 16px;">Hej <?php echo htmlspecialchars($first_name); ?>,</p>

    <?php if ($shipping_method === "gls") { ?>
        <p style="font-size: 16px;">Vi har behandlet din ordre, og den er nu sendt med GLS til din virksomheds adresse.</p>
        <!-- Mockup: the link doesn't go anywhere yet -->
        <p style="font-size: 16px;"><a href="#">Følg din pakke (Track &amp; Trace)</a></p>
    <?php } else { ?>
        <p style="font-size: 16px;">Vi har behandlet din ordre, og den er nu klar til afhentning på <?php echo htmlspecialchars(delivery_pickup_address); ?>.</p>
    <?php } ?>

    <p style="font-size: 16px;">Total: <strong><?php echo htmlspecialchars($formatted_total); ?> kr.</strong> eksl. moms</p>
    <p style="font-size: 16px;">Du modtager en faktura på beløbet. Fakturaen skal betales senest 14 dage efter modtagelse til reg.nr. 1234, kontonr. 12345674357.</p>
    <p style="font-size: 14px; color: #777;">Har du spørgsmål til din ordre, er du velkommen til at svare på invoice@ledstrip.dk</p>
</div>