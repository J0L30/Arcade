<?php

// The session must be started before any output, otherwise the captcha
// value is not stored reliably and PHP sends "headers already sent".
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Avoid look-alike characters (0/o, 1/l) so a human can read the code.
$chars = '23456789abcdefghjkmnpqrstuvwxyz';
$str = '';
for ($i = 0; $i < 5; $i++) {
	$str .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $str;
// Release the session lock before drawing the image.
session_write_close();

$img_handle = imagecreate(80, 35) or die('X');
$back_color = imagecolorallocate($img_handle, 102, 102, 153);
$txt_color = imagecolorallocate($img_handle, 255, 255, 255);
// imagestring() accepts font sizes 1-5. The old code passed 30, an invalid
// size, which breaks on PHP 8.
imagestring($img_handle, 5, 15, 10, $str, $txt_color);

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
imagepng($img_handle);
imagedestroy($img_handle);

?>
