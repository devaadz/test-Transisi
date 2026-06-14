<?php

function enkripsi($text)
{
  $hasil = '';

  for ($i = 0; $i < strlen($text); $i++) {

    $ascii = ord($text[$i]);

    if ($i % 2 == 0) {
      // posisi ganjil (+)
      $ascii += ($i + 1);
    } else {
      // posisi genap (-)
      $ascii -= ($i + 1);
    }

    $hasil .= chr($ascii);
  }

  return $hasil;
}

echo enkripsi("DFHKNQ");
echo enkripsi("ASDADAS");
echo enkripsi("DERFACAC");
