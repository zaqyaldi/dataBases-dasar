<?php
//mengkoneksi ke database
$konek = mysqli_connect("localhost", "root", "", "covid-19");

//cek koneksi
if (!$konek) {
    die("koneksi gagal: " . mysqli_connect_error());
}

//proses simpan data
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $umur = $_POST['umur'];

    mysqli_query($konek, "INSERT INTO siswa VALUES ('', '$nama', '$kelas', '$umur')");
}

//proses hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($konek, "DELETE FROM siswa WHERE id='$id'");
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CRUD Sederhana Data Siswa</title>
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

<hr>

<h2>Data Siswa</h2>

<table border="1" cellpadding="10">
  <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Kelas</th>
      <th>Umur</th>
      <th>Aksi</th>
  </tr>

<?php
$no = 1;
$data = mysqli_query($konek, "SELECT * FROM siswa");
while ($d = mysqli_fetch_array($data)) {
?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $d['nama']; ?></td>
      <td><?= $d['kelas']; ?></td>
      <td><?= $d['umur']; ?></td>
      <td>
          <a href="?hapus=<?= $d['id']; ?>" onclick="return confirm('Yakin Hapus Data?')">
              Hapus
          </a>
      </td>
    </tr>
<?php } ?>

    </table>
  </body>
</html>

