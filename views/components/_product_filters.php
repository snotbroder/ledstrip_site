<?php

/** @var ProductSearch $search */
// The checkboxes are outside the form, so they use form="product-search"

$filter_options = $search->getFilterOptions();
$selected_count = $search->countSelectedFilters();
?>
<div class="bg-(--darkened-blackbean) p-6 rounded-t-md">
    <h5 class="font-bungee text-(--pure-eggshell)">Filter</h5>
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
</div>

<div class=" flex flex-col gap-6 p-6">
                    <?php if (count(array_filter($filter_options)) === 0): ?>
                <p class="small">Der er ingen filtre for denne produkttype</p>
            <?php endif; ?>

            <?php foreach (ProductSearch::FILTERS as $key => $filter): ?>
                <?php if (count($filter_options[$key]) === 0) continue; ?>
                <fieldset class="flex flex-col gap-2">
                    <legend class="font-sora text-(--darkened-blackbean) font-medium mb-2"><?php _($filter["label"]) ?></legend>
                    <?php foreach ($filter_options[$key] as $i => $value): ?>
                        <label for="filter-<?php _($key) ?>-<?php _($i) ?>" class="flex items-center gap-2 cursor-pointer">
                            <input form="product-search" type="checkbox" class="accent-(--darkened-sea) w-4 h-4 cursor-pointer"
                                id="filter-<?php _($key) ?>-<?php _($i) ?>"
                                name="<?php _($key) ?>[]"
                                value="<?php _($value) ?>"
                                <?php if ($search->isFilterSelected($key, $value)) echo "checked"; ?>
                                onchange="this.form.requestSubmit()">
                            <p class="small"><?php _(_format_filter_option($key, $value)) ?></p>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
    </div>