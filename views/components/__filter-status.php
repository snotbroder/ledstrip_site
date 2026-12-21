<?php

/** @var ProductSearch $search */
$selected_count = $search->countSelectedFilters();
?>
<div class="flex justify-between items-center gap-4 mt-1">
    <p class="small text-(--pure-eggshell)">
        <?php if ($selected_count === 0): ?>
            Ingen filtre valgt
        <?php else: ?>
            <?php _($selected_count) ?> <?php _($selected_count === 1 ? "filter" : "filtre") ?> valgt
        <?php endif; ?>
    </p>
    <?php if ($selected_count > 0): ?>
        <button type="button" onclick="document.querySelectorAll('#product-filters input:checked').forEach(input => input.checked = false); document.querySelector('#product-search').requestSubmit()">
            <p class="small underline text-(--pure-eggshell) cursor-pointer font-sora"">Nulstil</p>
        </button>
    <?php endif; ?>
</div>
