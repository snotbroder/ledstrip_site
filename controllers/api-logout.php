<?php

// Empty the session data and delete session on the server
$_SESSION = [];
session_destroy();

http_response_code(200);
?>
<browser mix-redirect="/"></browser>