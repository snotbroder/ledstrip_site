<?php

/** @var ProductSearch $search */
$selected_count = $search->countSelectedFilters();
?>
<div class="flex justify-between items-center gap-4 mt-1">
    <p class="small text-(--pure-eggshell)">
        <?php if ($selected_count === 0): ?>
            Ingen filtre valgt
        <?php else: ?>
            <?php _esc($selected_count) ?> <?php _esc($selected_count === 1 ? "filter" : "filtre") ?> valgt
        <?php endif; ?>
    </p>
    <?php if ($selected_count > 0): ?>
        <button id="reset-filters" type="button">
            <p class="small underline text-(--pure-eggshell) cursor-pointer font-sora"">Nulstil</p>
        </button>
    <?php endif; ?>
</div>
