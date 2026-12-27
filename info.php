<?php
    header("Content-Type: application/json");
    echo json_encode([
    "application" => "tp-docker-php",
    "version" => getenv("APP_VERSION") ?: "1.0.0",
    "php" => PHP_VERSION,
    "conteneur" => gethostname(),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);