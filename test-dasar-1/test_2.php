<?php

function hitungHurufKecil($string)
{
  $jumlah = 0;

  foreach (str_split($string) as $char) {
    if (ctype_lower($char)) {
      $jumlah++;
    }
  }

  return $jumlah;
}

if (isset($_POST['kata'])) {
  $input = $_POST['kata'];
  $hasil = hitungHurufKecil($input);
}
?>

<form method="POST">
  <input type="text" name="kata" placeholder="Masukkan kata">
  <button type="submit">Hitung</button>
</form>

<?php if (isset($hasil)): ?>
  <p>
    "<?php echo $input; ?>" mengandung
    <?php echo $hasil; ?> buah huruf kecil.
  </p>
<?php endif; ?>