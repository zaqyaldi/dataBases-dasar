<?php
//mengkoneksi ke database
$konek = mysqli_connect("localhost", "root", "", "latihan");

//cek koneksi
if (!$konek) {
    die("koneksi gagal");
}

//proses simpan data
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $umur = $_POST['umur'];

    $simpan = mysqli_query($konek,
          "INSERT INTO siswa (nama, kelas, umur)
          VALUES ('$nama', '$kelas', '$umur')"
    );

    if ($simpan) {
        echo "<p style='color:green;'>Data Berhasil Disimpan</p>";
    } else {
        echo "<p style='color:red;'>Data Gagal Disimpan</p>";

    }
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Latihan Input Data Siswa</title>
  </head>
  <body>

  <h2>Form Tempat Input Data Siswa</h2>

    <form method="post">
      <label>Nama</label><br>
      <input type="text" name="nama" required /><br><br>

      <label>Kelas</label><br>
      <input type="text" name="kelas" required /><br><br>

      <label>Umur</label><br>
      <input type="text" name="umur" required /><br><br>
      <button type="submit" name="simpan">Simpan Data</button>
    </form>
  </body>
</html>
