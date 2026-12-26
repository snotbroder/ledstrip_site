<?php

/** @var int $pending_count */
?>

<?php if ($pending_count > 0) { ?>
    <p class="small tag-warning"><?php _esc($pending_count == 1 ? "1 ordre afventer behandling" : "$pending_count ordrer afventer behandling"); ?></p>
<?php } ?>
