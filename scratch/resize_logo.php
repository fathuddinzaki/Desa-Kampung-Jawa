<?php
// Resize logo_desa.png to optimal web size (300px width high-DPI crisp) with alpha channel preserved
$sourceFile = 'uploads/galeri/logo_desa.png';
$destFile = 'assets/images/logo_desa.png';

list($origWidth, $origHeight) = getimagesize($sourceFile);
$newWidth = 200;
$newHeight = (int)($origHeight * ($newWidth / $origWidth));

$src = imagecreatefrompng($sourceFile);
$dst = imagecreatetruecolor($newWidth, $newHeight);

// Enable alpha blending and save alpha
imagealphablending($dst, false);
imagesavealpha($dst, true);
$transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);

// Resample with highest quality
imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
imagepng($dst, $destFile, 8);

imagedestroy($src);
imagedestroy($dst);

echo "RESIZED_LOGO_SUCCESS: {$newWidth}x{$newHeight}\n";
