<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$target = $_GET['redirect'];
	$parts = parse_url($target);
	if ($parts === false || isset($parts['host']) || isset($parts['scheme'])) {
		http_response_code (400);
		exit("External redirects are not allowed.");
	}
	header ("location: " . $target);
	exit;
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
