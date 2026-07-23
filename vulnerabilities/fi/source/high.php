<?php

// The page we wish to display
$file = $_GET[ 'page' ];

// Input validation
if( ( !fnmatch( "file*", $file ) || strpos( $file, ".." ) !== false || strpos( $file, "://" ) !== false ) && $file != "include.php" ) {
	// This isn't the page we want!
	echo "ERROR: File not found!";
	exit;
}

?>
