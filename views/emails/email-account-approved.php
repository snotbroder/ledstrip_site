<?php

/** @var string $first_name **/
/** @var string $login_url **/ ?>

<div style="font-family: sans-serif; max-width: 500px;">
    <h1 style="font-size: 22px;">Din konto er aktiveret</h1>
    <p style="font-size: 16px;">Hej <?php echo htmlspecialchars($first_name); ?>,</p>
    <p style="font-size: 16px;">Vi har godkendt din konto, så du nu kan logge ind og handle hos os.</p>
    <p style="font-size: 16px;"><a href="<?php echo htmlspecialchars($login_url); ?>">Log ind her</a></p>
    <p style="font-size: 14px; color: #777;">Har du ikke oprettet en bruger, kan du se bort fra denne e-mail.</p>
</div>
