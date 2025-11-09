<?php
session_start();

// Generate random CAPTCHA text
$captcha_text = '';
$characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // Excluding confusing characters
for ($i = 0; $i < 6; $i++) {
    $captcha_text .= $characters[rand(0, strlen($characters) - 1)];
}

// Store in session
$_SESSION['captcha'] = $captcha_text;

// Create image
$width = 150;
$height = 50;
$image = imagecreatetruecolor($width, $height);

// Colors
$bg_color = imagecolorallocate($image, 255, 255, 255);
$text_color = imagecolorallocate($image, 0, 0, 0);
$line_color = imagecolorallocate($image, 64, 64, 64);
$noise_color = imagecolorallocate($image, 200, 200, 200);

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $bg_color);

// Add noise (dots)
for ($i = 0; $i < 50; $i++) {
    imagesetpixel($image, rand(0, $width), rand(0, $height), $noise_color);
}

// Add lines
for ($i = 0; $i < 5; $i++) {
    imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $line_color);
}

// Add text
$font_size = 20;
$x = 15;
for ($i = 0; $i < strlen($captcha_text); $i++) {
    $angle = rand(-15, 15);
    $y = rand(30, 40);
    imagestring($image, 5, $x, $y - 10, $captcha_text[$i], $text_color);
    $x += 20;
}

// Output image
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>
