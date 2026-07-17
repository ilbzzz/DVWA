<?php

$html = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	$cookie_value = random_int(1, 2147483647);
	setcookie("dvwaSession", (string)$cookie_value);
}

?>
