<?php

// The page we wish to display
$file = $_GET[ 'page' ];

// Input validation
if( ( !fnmatch( "file*", $file ) && $file != "include.php" ) || strpos( $file, "file:" ) === 0 ) {
	// This isn't the page we want!
	echo "ERROR: File not found!";
	exit;
}

?>
