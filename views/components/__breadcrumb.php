<?php

/** @var string $title */
// Got help from claude
$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$url_parts = explode("/", trim($url, "/"));

$type = "";
if ($url_parts[0] === "produkt" && isset(product_types[$url_parts[1]])) {
    $type = $url_parts[1];
}

// Light text when it's inside the colored heading
if (isset($breadcrumb_light)) {
    $margin = "mb-4";
    $link_color = "text-(--pure-eggshell)";
    $page_color = "text-(--pure-eggshell)";
} else {
    $margin = "mb-8";
    $link_color = "text-(--light-blackbean)";
    $page_color = "text-(--darkened-sea)";
}
?>

<nav class="<?php _esc($margin) ?>" aria-label="Breadcrumb">
    <p class="<?php _esc($link_color) ?> small">
        <a class="hover:underline" href="/">Katalog</a> /
        <?php if ($type !== "") : ?>
            <a class="hover:underline" href="/?type=<?php _esc($type) ?>"><?php _esc(_format_product_type($type)) ?></a> /
        <?php endif ?>
        <span class="<?php _esc($page_color) ?>" aria-current="page"><?php _esc($title) ?></span>
    </p>
</nav>