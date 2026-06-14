<?php

function tampilkanTabel()
{
  $blackCells = [
    1,
    2,
    5,
    7,
    10,
    11,
    13,
    14,
    17,
    19,
    22,
    23,
    25,
    26,
    29,
    31,
    34,
    35,
    37,
    38,
    41,
    43,
    46,
    47,
    49,
    50,
    53,
    55,
    58,
    59,
    61,
    62
  ];

  echo '<table border="1" cellspacing="0" cellpadding="15">';

  $angka = 1;

  for ($row = 1; $row <= 8; $row++) {

    echo '<tr>';

    for ($col = 1; $col <= 8; $col++) {

      $bg = in_array($angka, $blackCells) ? 'black' : 'white';
      $color = in_array($angka, $blackCells) ? 'white' : 'black';

      echo "<td style='background:$bg;color:$color;text-align:center;width:40px;'>
                    $angka
                  </td>";

      $angka++;
    }

    echo '</tr>';
  }

  echo '</table>';
}

tampilkanTabel();
