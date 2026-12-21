<?php

/** @var string $title */
// Got help from claude
// Split the URL into parts
$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$url_parts = explode("/", trim($url, "/"));

// Product pages also show the type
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

<nav class="<?php _($margin) ?>" aria-label="Breadcrumb">
    <p class="<?php _($link_color) ?> small">
        <a class="hover:underline" href="/">Katalog</a> /
        <?php if ($type !== "") : ?>
            <a class="hover:underline" href="/?type=<?php _($type) ?>"><?php _(_format_product_type($type)) ?></a> /
        <?php endif ?>
        <span class="<?php _($page_color) ?>" aria-current="page"><?php _($title) ?></span>
    </p>
</nav>