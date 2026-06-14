<form method="POST">
  <input type="text" name="kata" placeholder="Masukkan kata">
  <button type="submit">Cek</button>
</form>


<?php

function generateNGram($input)
{
  $words = explode(' ', strtolower(trim($input)));

  // Unigram
  $unigram = $words;

  // Bigram
  $bigram = [];
  for ($i = 0; $i < count($words) - 1; $i++) {
    $bigram[] = $words[$i] . ' ' . $words[$i + 1];
  }

  // Trigram
  $trigram = [];
  for ($i = 0; $i < count($words) - 2; $i++) {
    $trigram[] = $words[$i] . ' ' . $words[$i + 1] . ' ' . $words[$i + 2];
  }

  echo "Input : $input<pre>";

  echo "Unigram :<pre>";
  echo implode(', ', $unigram);

  echo "<pre><pre>Bigram :<pre>";
  echo implode(', ', $bigram);

  echo "<pre><pre>Trigram :<pre>";
  echo implode(', ', $trigram);
}

// Input bebas

if (isset($_POST['kata'])) {
  $input = $_POST['kata'];
  $hasil = generateNGram($input);
}
?>