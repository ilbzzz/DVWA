<?php

// The page we wish to display
$file = $_GET[ 'page' ];

// Input validation
if (
    strpos( $file, "http://" ) !== false ||
    strpos( $file, "https://" ) !== false ||
    strpos( $file, "../" ) !== false ||
    strpos( $file, "..\\" ) !== false
) {
    // This isn't the page we want!
    echo "ERROR: File not found!";
    exit;
}

?>
