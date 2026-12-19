<?php
require_once ROOT . "/config/_.php";

// Got help from Claude 
// I used OOP technique to for the filter system, making a dynamic prepared SQL query
//
// Usage:
//   $search = new ProductSearch($_db);
//   $search->setType("ledstrip");
//   $search->setSearchText("24V");
//   $search->setFilters($_GET);
//   $products = $search->getProducts();
//
// Each setting adds a condition to the WHERE part of the query.
class ProductSearch
{
    // The filters in the sidebar. The key is the checkbox name in the form
    public const FILTERS = [
        "voltage"     => ["column" => "product_voltage",     "label" => "Spænding"],
        "ip"          => ["column" => "product_ip_class",    "label" => "IP-klasse"],
        "color"       => ["column" => "product_color",       "label" => "Farve"],
        "length"      => ["column" => "product_length",      "label" => "Længde"],
        "environment" => ["column" => "product_environment", "label" => "Miljø"],
    ];

    // The columns the search text is matched against with LIKE
    private const SEARCH_COLUMNS = [
        "product_name",
        "product_sku",
        "product_description",
        "product_color",
        "product_diode_mount",
        "product_environment",
    ];

    private PDO $db;
    private string $type = "";       // "" = all product types
    private string $searchText = ""; // "" = no text search
    private int $limit = 0;          // 0 = no limit, all matching products
    private array $filters = [];     // checked values, e.g. ["voltage" => ["12.00", "24.00"]]
    private ?array $filterOptions = null; // null = not loaded yet

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // The setters take the raw value from $_GET/$_POST. That can also be an array
    // (e.g. a hand-typed url like ?type[]=x), so anything that isn't text is ignored.

    // Only accepts the types from product_types in config/_.php.
    // Anything else (e.g. "" for "Alle produkter") means: show all types
    public function setType($type): void
    {
        $type = is_string($type) ? trim($type) : "";
        if (array_key_exists($type, product_types)) {
            $this->type = $type;
        } else {
            $this->type = "";
        }
        // New type = new filter options
        $this->filterOptions = null;
    }

    // Only keeps values that are in the filter options, so call setType() first
    public function setFilter(string $key, $values): void
    {
        if (!array_key_exists($key, self::FILTERS)) {
            return;
        }
        // e.g. ?voltage=12 instead of ?voltage[]=12
        if (!is_array($values)) {
            $values = [$values];
        }

        $options = $this->getFilterOptions()[$key];
        $selected = [];
        foreach ($values as $value) {
            if (is_string($value) && in_array($value, $options, true)) {
                $selected[] = $value;
            }
        }

        if (count($selected) > 0) {
            $this->filters[$key] = array_values(array_unique($selected));
        } else {
            unset($this->filters[$key]);
        }
    }

    // From $_GET or $_POST
    public function setFilters(array $input): void
    {
        foreach (self::FILTERS as $key => $filter) {
            $this->setFilter($key, $input[$key] ?? []);
        }
    }

    public function setSearchText($searchText): void
    {
        $this->searchText = is_string($searchText) ? trim($searchText) : "";
    }

    // Max number of products to return, e.g. 4 for the search dropdown in the header
    public function setLimit(int $limit): void
    {
        $this->limit = max(0, $limit);
    }

    // Getters: the page uses these to show the current search in the form
    public function getType(): string
    {
        return $this->type;
    }

    public function getSearchText(): string
    {
        return $this->searchText;
    }

    public function isFilterSelected(string $key, string $value): bool
    {
        return in_array($value, $this->filters[$key] ?? [], true);
    }

    public function countSelectedFilters(): int
    {
        $count = 0;
        foreach ($this->filters as $values) {
            $count += count($values);
        }
        return $count;
    }

    // Gets the filter options from the products in the database, only for the chosen type
    public function getFilterOptions(): array
    {
        if ($this->filterOptions !== null) {
            return $this->filterOptions;
        }

        $params = [];
        $typeCondition = "";
        if ($this->type !== "") {
            $typeCondition = "AND product_type = :type";
            $params[":type"] = $this->type;
        }

        $this->filterOptions = [];
        foreach (self::FILTERS as $key => $filter) {
            $column = $filter["column"];
            $sql = "SELECT DISTINCT $column FROM products
                    LEFT JOIN product_specs ON product_specs.product_fk = products.product_pk
                    WHERE product_deleted_at = 0 AND product_status = 1 AND $column IS NOT NULL $typeCondition
                    ORDER BY $column";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $values = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if ($key === "length") {
                $values = $this->getLengthRanges($values);
            }

            // "Indendørs og udendørs" is shown as both Indendørs and Udendørs
            if ($key === "environment" && in_array(product_environment_both, $values, true)) {
                $values = array_diff(product_environments, [product_environment_both]);
            }

            // No empty checkboxes
            $values = array_filter($values, fn($value) => trim($value) !== "");
            $this->filterOptions[$key] = array_values($values);
        }
        return $this->filterOptions;
    }

    // Only the ranges that have at least one product, e.g. ["under-1", "5-10"]
    private function getLengthRanges(array $lengths): array
    {
        $ranges = [];
        foreach (product_length_ranges as $rangeKey => $range) {
            foreach ($lengths as $length) {
                if ($length >= $range["min"] && ($range["max"] === null || $length < $range["max"])) {
                    $ranges[] = $rangeKey;
                    break;
                }
            }
        }
        return $ranges;
    }

    // Runs the query and returns the matching products
    public function getProducts(): array
    {
        $where = [];  // the conditions, joined with AND at the end
        $params = []; // the values for the :placeholders in $where

        // Never show soft-deleted or inactive products
        $where[] = "product_deleted_at = 0";
        $where[] = "product_status = 1";

        if ($this->type !== "") {
            $where[] = "product_type = :type";
            $params[":type"] = $this->type;
        }

        if ($this->searchText !== "") {
            // % and _ are wildcards in LIKE, so escape them to search for them literally
            $escapedText = addcslashes($this->searchText, "%_\\");

            // One "column LIKE :search_x" per column, joined with OR:
            // the product matches if the text is found in at least one of them
            $likeConditions = [];
            foreach (self::SEARCH_COLUMNS as $i => $column) {
                $likeConditions[] = "$column LIKE :search_$i";
                $params[":search_$i"] = "%" . $escapedText . "%";
            }
            $where[] = "(" . implode(" OR ", $likeConditions) . ")";
        }

        // OR inside one filter (12 V or 24 V), AND between filters (12 V and IP67)
        foreach ($this->filters as $key => $values) {
            $column = self::FILTERS[$key]["column"];
            $valueConditions = [];
            foreach ($values as $i => $value) {
                $placeholder = ":{$key}_$i";
                if ($key === "length") {
                    $range = product_length_ranges[$value];
                    if ($range["max"] === null) {
                        $valueConditions[] = "$column >= {$placeholder}_min";
                    } else {
                        $valueConditions[] = "($column >= {$placeholder}_min AND $column < {$placeholder}_max)";
                        $params["{$placeholder}_max"] = $range["max"];
                    }
                    $params["{$placeholder}_min"] = $range["min"];
                } elseif ($key === "environment") {
                    // Products for both also show up under Indendørs and Udendørs
                    $valueConditions[] = "$column IN ($placeholder, :environment_both)";
                    $params[":environment_both"] = product_environment_both;
                    $params[$placeholder] = $value;
                } else {
                    $valueConditions[] = "$column = $placeholder";
                    $params[$placeholder] = $value;
                }
            }
            $where[] = "(" . implode(" OR ", $valueConditions) . ")";
        }

        // LEFT JOIN, so products without specs are included
        $sql = "SELECT products.*, product_specs.* FROM products
                LEFT JOIN product_specs ON product_specs.product_fk = products.product_pk
                WHERE " . implode(" AND ", $where) . "
                ORDER BY product_pk";

        // Written straight into the SQL instead of as a :placeholder, because PDO sends
        if ($this->limit > 0) {
            $sql .= " LIMIT " . $this->limit;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
