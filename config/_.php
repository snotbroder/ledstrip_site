<?php

// ##############################
function _($text)
{
    echo htmlspecialchars($text);
}

// ##############################
// Only employees (2) and admins (3) can see the dashboard, everyone else gets the 404 page
define("user_authority_employee", 2);
function _require_employee()
{
    if (!isset($_SESSION["user"]) || $_SESSION["user"]["user_authority"] < user_authority_employee) {
        http_response_code(404);
        $title = "Siden blev ikke fundet";
        require ROOT . "/views/page-error.php";
        exit;
    }
}

// ##############################
// Check if the user is admin (3), only admins can delete users
define("user_authority_admin", 3);
function _is_admin()
{
    return isset($_SESSION["user"]) && $_SESSION["user"]["user_authority"] >= user_authority_admin;
}

// ##############################
// Max amount of one product in the cart
define("cart_max_quantity", 50);

// ##############################
// Delivery methods in the cart. TODO: change to the real GLS price and address
define("delivery_gls_price", 99);
define("delivery_pickup_address", "Sorgenfri Torv 25, 2830 Virum");

// ##############################
// How long after an order is marked as processed it can be moved back to pending (2 hours, in seconds)
define("order_revert_seconds", 2 * 60 * 60);

// ############################## Got help from Claude
// Danish number format: 16.00 -> 16, 10.5 -> 10,50, 10000.65 -> 10.000,65
// Returns "" for null
function _format_number($value)
{
    if ($value === null || $value === "") {
        return "";
    }
    $formatted = number_format((float) $value, 2, ",", ".");

    // Remove ",00" from whole numbers
    if (str_ends_with($formatted, ",00")) {
        return substr($formatted, 0, -3);
    }
    return $formatted;
}

// ##############################
// Got help from claude
// Length ranges for the filter on the index page. min is included, max is not. null = no max
define("product_length_ranges", [
    "under-1" => ["label" => "Under 1 m",    "min" => 0,  "max" => 1],
    "1-3"     => ["label" => "1–3 m",        "min" => 1,  "max" => 3],
    "3-5"     => ["label" => "3–5 m",        "min" => 3,  "max" => 5],
    "5-10"    => ["label" => "5–10 m",       "min" => 5,  "max" => 10],
    "10-plus" => ["label" => "10 m og over", "min" => 10, "max" => null],
]);

// ##############################
// Adds the unit to a filter option: 16.00 -> "16 V"
function _format_filter_option($key, $value)
{
    if ($key === "voltage") return _format_number($value) . " V";
    if ($key === "length") return product_length_ranges[$value]["label"];
    if ($key === "ip") return "IP" . _format_number($value);
    return $value;
}

// ##############################
// Stolen from https://stackoverflow.com/questions/2040240/php-function-to-generate-v4-uuid
function uuidv4_nodash()
{
    $data = random_bytes(16);

    $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10

    return vsprintf('%s%s%s%s%s%s%s%s', str_split(bin2hex($data), 4));
}

// ##############################
define("review_body_min", 5);
define("review_body_max", 500);
function _validate_review_body()
{
    $review_body = $_POST["review_body"] ?? "";
    $review_body = trim($review_body);
    if (strlen($review_body) < review_body_min) {
        throw new Exception("Review must be at least " . review_body_min . " characters long", 400);
    }
    if (strlen($review_body) > review_body_max) {
        throw new Exception("Review must be max " . review_body_max . " characters long", 400);
    }
    return $review_body;
}

// ##############################
// Product type: value must be one of the allowed <option> values
// The key is the <option> value, the value is the SKU prefix
define("product_types", [
    "ledstrip" => "LED",
    "controller" => "CON",
    "andet" => "AND",
    "beslag-og-montering" => "BES",
]);
function _validate_product_type()
{
    $product_type = trim($_POST["product_type"] ?? "");
    if (!array_key_exists($product_type, product_types)) {
        throw new Exception("Vælg venligst en gyldig produkttype", 400);
    }
    return $product_type;
}

// ##############################
// Product environment: the options in the dropdown, saved as they are
define("product_environment_both", "Indendørs og udendørs");
define("product_environments", ["Indendørs", "Udendørs", product_environment_both]);

// Optional: returns null when nothing is chosen
function _validate_product_environment()
{
    $product_environment = trim($_POST["product_environment"] ?? "");
    if ($product_environment === "") {
        return null;
    }
    if (!in_array($product_environment, product_environments, true)) {
        throw new Exception("Vælg venligst et gyldigt miljø", 400);
    }
    return $product_environment;
}

// ##############################
// Makes the product type readable in the UI: "beslag-og-montering" -> "Beslag og montering"
function _format_product_type($product_type)
{
    return ucfirst(str_replace("-", " ", $product_type));
}

// ##############################
// Pass $required = false for optional fields: an empty field then returns null
function _validate_decimal($field, $label, $required = true)
{
    $value = trim($_POST[$field] ?? "");
    $value = str_replace(" ", "", $value);

    if ($value === "") {
        if ($required) {
            throw new Exception("Udfyld venligst feltet: $label", 400);
        }
        return null;
    }

    if (str_contains($value, ",")) {
        // Danish: "." = thousands, "," = decimals -> 10.000,65 becomes 10000.65
        $value = str_replace(".", "", $value);
        $value = str_replace(",", ".", $value);
    } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $value)) {
        // Only thousands separators, no decimals -> 10.000 becomes 10000
        $value = str_replace(".", "", $value);
    }

    if (!is_numeric($value) || $value < 0) {
        throw new Exception("$label skal være et positivt tal", 400);
    }
    return round((float) $value, 2);
}

// ##############################
// Optional text field: returns the trimmed text, or null when left empty
function _optional_text($field)
{
    $value = trim($_POST[$field] ?? "");
    return $value === "" ? null : $value;
}

// ##############################
// Product image: only webp, png and jpg/jpeg
// The key is the real file type (read from the file's content), the value is the extension it is saved with
define("product_image_types", [
    "image/webp" => "webp",
    "image/png"  => "png",
    "image/jpeg" => "jpg",
]);
define("product_image_extensions", ["webp", "png", "jpg", "jpeg"]);
define("product_image_max_size", 2 * 1024 * 1024); // 2 MB (PHP's default upload_max_filesize)
define("product_image_default", "/static/assets/images/product-default.webp"); // used when no image is uploaded

// Returns the extension to save the file with, e.g. "png"
// Returns null when no image was uploaded (the product then gets product_image_default)
function _validate_product_image()
{
    $image = $_FILES["product_img_path_1"] ?? null;

    if (!$image || $image["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($image["error"] === UPLOAD_ERR_INI_SIZE || $image["error"] === UPLOAD_ERR_FORM_SIZE) {
        throw new Exception("Billedet må max være 2 MB", 400);
    }
    if ($image["error"] !== UPLOAD_ERR_OK) {
        throw new Exception("Billedet kunne ikke uploades, prøv igen", 400);
    }
    if ($image["size"] > product_image_max_size) {
        throw new Exception("Billedet må max være 2 MB", 400);
    }

    // 1. The filename must end in an allowed extension
    $extension = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));
    if (!in_array($extension, product_image_extensions, true)) {
        throw new Exception("Billedet skal være webp, png eller jpg", 400);
    }

    // 2. The file's actual content must be an allowed image type
    //    (stops e.g. a php file renamed to .png)
    $mime_type = (new finfo(FILEINFO_MIME_TYPE))->file($image["tmp_name"]);
    if (!array_key_exists($mime_type, product_image_types)) {
        throw new Exception("Billedet skal være webp, png eller jpg", 400);
    }

    // Save with the extension that matches the content, not the one the user sent
    return product_image_types[$mime_type];
}

// ##############################
// Generates the next SKU for a product type, e.g. LED-001, LED-002, CON-001
// Looks up the highest existing number for that prefix (also soft-deleted products,
// so an SKU is never reused) and adds 1
function _generate_product_sku($db, $product_type)
{
    $prefix = product_types[$product_type];

    // "LED-" is 4 characters, so the number starts at position 5
    $sql = "SELECT MAX(CAST(SUBSTRING(product_sku, 5) AS UNSIGNED)) AS max_number
            FROM products
            WHERE product_sku LIKE :prefix";
    $stmt = $db->prepare($sql);
    $stmt->execute([":prefix" => $prefix . "-%"]);
    $max_number = (int) $stmt->fetch()["max_number"];

    $next_number = $max_number + 1;
    return $prefix . "-" . str_pad($next_number, 3, "0", STR_PAD_LEFT);
}

// ##############################
define("search_max", 50);
function _validate_search($search)
{
    // Can be an array from a hand-typed url like ?search[]=x
    if (!is_string($search)) {
        throw new Exception("Ugyldig søgning", 400);
    }
    $search = trim($search);
    if (mb_strlen($search) > search_max) {
        throw new Exception("Søgningen må højst være " . search_max . " tegn", 400);
    }
    if (!preg_match('/^[\p{L}\p{N}\s\-.,\/+()]*$/u', $search)) {
        throw new Exception("Søgningen må kun indeholde bogstaver, tal, mellemrum og - . , / + ( )", 400);
    }
    return $search;
}

// ##############################
// Product status: 1 = aktiv, 0 = inaktiv
define("product_statuses", ["0", "1"]);
function _validate_product_status()
{
    $product_status = $_POST["product_status"] ?? "";
    if (!in_array($product_status, product_statuses, true)) {
        throw new Exception("Vælg venligst en gyldig status", 400);
    }
    return (int) $product_status;
}

// ##############################
// Required text field: returns the trimmed text
function _validate_required_text($field, $label)
{
    $value = trim($_POST[$field] ?? "");
    if ($value === "") {
        throw new Exception("Udfyld venligst feltet: $label", 400);
    }
    return $value;
}

// ##############################
// Storage amount: required whole number, 0 or more
function _validate_storage_amount()
{
    $value = trim($_POST["product_storage_amount"] ?? "");
    if ($value === "") {
        throw new Exception("Udfyld venligst feltet: Lagerantal", 400);
    }
    if (!ctype_digit($value)) {
        throw new Exception("Lagerantal skal være et helt tal (0 eller mere)", 400);
    }
    return (int) $value;
}

// ##############################
// All product fields from the create/edit product form, used by api-create-product and api-update-product
// Returns the validated values (keys = column names), throws an exception on the first error
// "img_extension" is null when no new image was uploaded
function _validate_product_input()
{
    return [
        // Required (the fields with the required attribute in the form)
        "product_name"           => _validate_required_text("product_name", "Produktnavn"),
        "product_type"           => _validate_product_type(),
        "product_price"          => _validate_decimal("product_price", "Pris"),
        "product_status"         => _validate_product_status(),
        "product_storage_amount" => _validate_storage_amount(),

        // Optional text: null when left empty
        "product_description"    => _optional_text("product_description"),
        "product_img_desc"       => _optional_text("product_img_desc"),
        "product_environment"    => _validate_product_environment(),
        "product_diode_mount"   => _optional_text("product_diode_mount"),
        "product_color"          => _optional_text("product_color"),

        // Tekniske specifikationer: optional, decimals allowed, null when left empty
        "product_length"         => _validate_decimal("product_length", "Længde", false),
        "product_voltage"        => _validate_decimal("product_voltage", "Spænding", false),
        "product_effect"         => _validate_decimal("product_effect", "Effekt", false),
        "product_bit"            => _validate_decimal("product_bit", "Bit", false),
        "product_kelvin"         => _validate_decimal("product_kelvin", "Kelvin", false),
        "product_ip_class"       => _validate_decimal("product_ip_class", "IP-klasse", false),

        // Image: optional
        "img_extension"          => _validate_product_image(),
    ];
}

// ##############################
// Required field with only digits, between $min and $max digits long
function _validate_digits($field, $label, $min, $max)
{
    $value = _validate_required_text($field, $label);
    if (!ctype_digit($value) || strlen($value) < $min || strlen($value) > $max) {
        if ($min === $max) {
            throw new Exception("$label skal være $min cifre", 400);
        }
        throw new Exception("$label skal være mellem $min og $max cifre", 400);
    }
    return $value;
}

// ##############################
// The person fields from step 1 of the create account form
// The company (name, CVR and address) is not validated here, it comes from _cvr_lookup()
function _validate_person_input()
{
    return [
        "user_name"         => _validate_required_text("user_name", "Fuldt navn"),
        "user_phone_prefix" => _validate_digits("user_phone_prefix", "Landekode", 1, 4),
        "user_phone"        => _validate_digits("user_phone", "Telefonnummer", 4, 15),
    ];
}

// ##############################
// Finds a company in the CVR register with https://cvrapi.dk
// $search can be a company name or a CVR nr.
// cvrapi.dk wants a User-Agent with the project name
function _cvr_lookup($search)
{
    $url = "https://cvrapi.dk/api?search=" . urlencode($search) . "&country=dk";
    $options = [
        "http" => [
            "header" => "User-Agent: Ledstrip webshop - bachelorprojekt",
        ],
    ];
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);

    if ($response === false) {
        throw new Exception("Kunne ikke slå CVR nr. op, prøv igen", 500);
    }

    $data = json_decode($response, true);

    // cvrapi.dk returns {"error": "NOT_FOUND"} if no company was found
    if (isset($data["error"])) {
        throw new Exception("Vi kunne ikke finde virksomheden: $search", 400);
    }

    // Companies that have closed down have an end date
    if ($data["enddate"] !== null) {
        throw new Exception("Virksomheden " . $data["name"] . " er ophørt", 400);
    }

    return [
        "company_cvr"     => (string) $data["vat"],
        "company_name"    => $data["name"],
        "company_address" => $data["address"],
        "company_city"    => $data["city"],
        "company_postal"  => $data["zipcode"],
    ];
}

// ##############################
define("user_email_max", 50); // same as the user_email column
define("user_avatar_default", "/static/assets/images/avatars/user-avatar-light-sea.png");

function _validate_email()
{
    $email = strtolower(_validate_required_text("user_email", "E-mail"));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Indtast en gyldig e-mail", 400);
    }
    if (strlen($email) > user_email_max) {
        throw new Exception("E-mail må højst være " . user_email_max . " tegn", 400);
    }
    return $email;
}

// ##############################
// Only splits on spaces, so double names with "-" stay together
function _first_name($full_name)
{
    return preg_split('/\s+/', trim($full_name))[0];
}

// ##############################
// Rules: at least 8 characters, 2 digits, 1 uppercase letter and 1 special character
// The password is not trimmed, spaces count as characters
function _validate_password()
{
    $password = $_POST["user_password"] ?? "";
    $repeat_password = $_POST["user_repeat_password"] ?? "";

    if (mb_strlen($password) < 8) {
        throw new Exception("Kodeordet skal være mindst 8 tegn", 400);
    }
    if (preg_match_all("/[0-9]/", $password) < 2) {
        throw new Exception("Kodeordet skal indeholde mindst 2 tal", 400);
    }
    if (!preg_match("/\p{Lu}/u", $password)) {
        throw new Exception("Kodeordet skal indeholde mindst 1 stort bogstav", 400);
    }
    if (!preg_match("/[^\p{L}\p{N}]/u", $password)) {
        throw new Exception("Kodeordet skal indeholde mindst 1 specialtegn", 400);
    }
    if ($password !== $repeat_password) {
        throw new Exception("De to kodeord er ikke ens", 400);
    }
    return $password;
}

// ############################## Got help from Claude, taken from an old project. Converts time into a readable string.
function _timeago($timestamp): void
{
    $seconds = time() - (int)$timestamp;
    $minutes = intdiv($seconds, 60);
    $hours   = intdiv($minutes, 60);
    $days    = intdiv($hours, 24);
    $weeks   = intdiv($days, 7);
    $months  = intdiv($days, 30);
    $years   = intdiv($days, 365);

    if ($seconds < 60)  $result = "lige nu";
    elseif ($minutes < 60)  $result = "$minutes minut"  . ($minutes > 1 ? "ter" : "") . " siden";
    elseif ($hours < 24)    $result = "$hours time"       . ($hours   > 1 ? "r" : "") . " siden";
    elseif ($days < 7)      $result = "$days dag"         . ($days    > 1 ? "e" : "") . " siden";
    elseif ($weeks < 4)     $result = "$weeks uge"       . ($weeks   > 1 ? "r" : "") . " siden";
    elseif ($months < 12)   $result = "$months måned"     . ($months  > 1 ? "er" : "") . " siden";
    else                    $result = "$years år"       . ($years   > 1 ? "" : "") . " siden";

    echo htmlspecialchars($result);
}
