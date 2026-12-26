<?php

/** @var array $new_user **/ ?>

<div style="font-family: sans-serif; max-width: 500px;">
    <h1 style="font-size: 22px;">En ny bruger afventer godkendelse</h1>
    <p style="font-size: 16px;">Der er oprettet en ny bruger, som skal godkendes før de kan logge ind.</p>
    <table style="font-size: 16px; margin: 16px 0;">
        <tr>
            <td style="padding-right: 12px; color: #777;">Navn</td>
            <td><?php echo htmlspecialchars($new_user["user_name"]); ?></td>
        </tr>
        <tr>
            <td style="padding-right: 12px; color: #777;">E-mail</td>
            <td><?php echo htmlspecialchars($new_user["user_email"]); ?></td>
        </tr>
        <tr>
            <td style="padding-right: 12px; color: #777;">Virksomhed</td>
            <td><?php echo htmlspecialchars($new_user["company_name"]); ?></td>
        </tr>
        <tr>
            <td style="padding-right: 12px; color: #777;">CVR</td>
            <td><?php echo htmlspecialchars($new_user["company_cvr"]); ?></td>
        </tr>
        <tr>
            <td style="padding-right: 12px; color: #777;">Oprettet</td>
            <td><?php echo _esc(date("d/m/Y, H:i")); ?></td>
        </tr>
    </table>
    <p style="font-size: 12px; color: #777;">Denne mail er automatisk oprettet af systemet.</p>
</div>