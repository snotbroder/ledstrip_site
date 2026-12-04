<?php

/** @var string $user_verify_code **/ ?>

<div style="font-family: sans-serif; max-width: 500px;">
    <h1 style="font-size: 22px;">Bekræft din e-mail</h1>
    <p style="font-size: 16px;">Indtast denne kode på siden for at bekræfte din konto:</p>
    <p style="font-size: 32px; font-weight: bold; letter-spacing: 6px;"><?php echo htmlspecialchars($user_verify_code); ?></p>
    <p style="font-size: 14px; color: #777;">Har du ikke oprettet en bruger, kan du se bort fra denne e-mail.</p>
</div>
