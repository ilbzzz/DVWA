<?php

// The page we wish to display
$file = $_GET[ 'page' ];

// Input validation
$file = str_replace( array( "http://", "https://" ), "", $file );
$file = str_replace( array( "../", "..\\" ), "", $file );

if ( strpos( $file, ".." ) !== false || strpos( $file, "://" ) !== false ) {
	echo "ERROR: File not found!";
	exit;
}

?>
