<?php
// PDO
try {
  // The login is in .env
  $dbUserName = getenv("DB_USER");
  $dbPassword = getenv("DB_PASSWORD");
  $dbConnection = "mysql:host=" . getenv("DB_HOST") . "; dbname=" . getenv("DB_NAME") . "; charset=utf8mb4";
  // utf8 every character in the world
  // mb4 every character and also emojies
  $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // try-catch
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // ['nickname']
    //PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ // ->nickname
    // PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_NUM // [[2],[],[]]
  ];
  $_db = new PDO(
    $dbConnection,
    $dbUserName,
    $dbPassword,
    $options
  );
} catch (PDOException $ex) {
  // Shows the full error on the page, for debugging
  // echo $ex;
  // exit(); //die

  // The details go in the server log, the user only sees a general message
  error_log("db: " . $ex->getMessage());
  http_response_code(500);
  exit("Der opstod en fejl, prøv igen senere");
}
