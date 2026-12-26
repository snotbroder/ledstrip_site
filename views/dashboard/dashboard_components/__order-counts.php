<?php

/** @var int $pending_count */
/** @var int $shipping_count */
/** @var int $pickup_count */
?>

<?php if ($pending_count > 0) { ?>
    <p><?php _esc("$shipping_count til forsendelse · $pickup_count til afhentning"); ?></p>
<?php } else { ?>
    <p>Ingen nye ordrer</p>
<?php } ?>
