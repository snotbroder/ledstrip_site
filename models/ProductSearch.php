<?php
require_once ROOT . "/config/_.php";

// Builds and runs the query for searching products on the index page.
//
// Usage:
//   $search = new ProductSearch($_db);
//   $search->setType("ledstrip");
//   $search->setSearchText("24V");
//   $products = $search->getProducts();
//
// Each setting adds a condition to the WHERE part of the query,
// so new filters (voltage, IP-class, ...) can be added the same way later.
class ProductSearch
{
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

    // Runs the query and returns the matching products
    public function getProducts(): array
    {
        $where = [];  // the conditions, joined with AND at the end
        $params = []; // the values for the :placeholders in $where

        // Never show soft-deleted products
        $where[] = "product_deleted_at = 0";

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

        $sql = "SELECT * FROM products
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
