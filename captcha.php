<?php

session_start();

/* ukuran gambar */

$width = 150;
$height = 50;

$image = imagecreatetruecolor($width,$height);

/* warna background */

$bg_color = imagecolorallocate(
    $image,
    rand(200,255),
    rand(200,255),
    rand(200,255)
);

imagefill($image,0,0,$bg_color);

/* buat kode captcha */

$characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

$kode = '';

for($i=0;$i<5;$i++){

    $kode .= $characters[rand(0,strlen($characters)-1)];

}

$_SESSION['captcha'] = $kode;

/* tambah noise titik */

for($i=0;$i<100;$i++){

    $noise_color = imagecolorallocate(
        $image,
        rand(150,255),
        rand(150,255),
        rand(150,255)
    );

    imagesetpixel(
        $image,
        rand(0,$width),
        rand(0,$height),
        $noise_color
    );
}

/* tambah garis acak */

for($i=0;$i<5;$i++){

    $line_color = imagecolorallocate(
        $image,
        rand(100,200),
        rand(100,200),
        rand(100,200)
    );

    imageline(
        $image,
        rand(0,$width),
        rand(0,$height),
        rand(0,$width),
        rand(0,$height),
        $line_color
    );
}

/* tulis text captcha */

$font_size = 5;

$text_width =
    imagefontwidth($font_size)
    * strlen($kode);

$text_height =
    imagefontheight($font_size);

$x = ($width - $text_width) / 2;
$y = ($height - $text_height) / 2;

$text_color = imagecolorallocate(
    $image,
    rand(0,100),
    rand(0,100),
    rand(0,100)
);

imagestring(
    $image,
    $font_size,
    $x,
    $y,
    $kode,
    $text_color
);

/* tampilkan gambar */

header("Content-type: image/png");

imagepng($image);

imagedestroy($image);

?>