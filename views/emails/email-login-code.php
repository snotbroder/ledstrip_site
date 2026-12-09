<?php

/** @var string $user_verify_code **/ ?>

<div style="font-family: sans-serif; max-width: 500px;">
    <h1 style="font-size: 22px;">Din login-kode</h1>
    <p style="font-size: 16px;">Indtast denne kode på siden for at logge ind. Koden virker i 10 minutter:</p>
    <p style="font-size: 32px; font-weight: bold; letter-spacing: 6px;"><?php echo htmlspecialchars($user_verify_code); ?></p>
    <p style="font-size: 14px; color: #777;">Har du ikke prøvet at logge ind, bør du skifte dit kodeord.</p>
</div>
