<?php

/** @var ProductSearch $search */
// The checkboxes are outside the form, so they use form="product-search"

$filter_options = $search->getFilterOptions();
?>
<div class=" flex flex-col gap-6 p-6">
                    <?php if (count(array_filter($filter_options)) === 0): ?>
                <p class="small">Der er ingen filtre for denne produkttype</p>
            <?php endif; ?>

            <?php foreach (ProductSearch::FILTERS as $key => $filter): ?>
                <?php if (count($filter_options[$key]) === 0) continue; ?>
                <fieldset class="flex flex-col gap-2">
                    <legend class="font-sora text-(--darkened-blackbean) font-medium mb-2"><?php _esc($filter["label"]) ?></legend>
                    <?php foreach ($filter_options[$key] as $i => $value): ?>
                        <label for="filter-<?php _esc($key) ?>-<?php _esc($i) ?>" class="flex items-center gap-2 cursor-pointer">
                            <input form="product-search" type="checkbox" class="accent-(--darkened-sea) w-4 h-4 cursor-pointer"
                                id="filter-<?php _esc($key) ?>-<?php _esc($i) ?>"
                                name="<?php _esc($key) ?>[]"
                                value="<?php _esc($value) ?>"
                                <?php if ($search->isFilterSelected($key, $value)) echo "checked"; ?>
                                data-auto-submit>
                            <p class="small"><?php _esc(_format_filter_option($key, $value)) ?></p>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
    </div>