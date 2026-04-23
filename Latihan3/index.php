<?php
// konek ke database
$konek = mysqli_connect("localhost", "root", "", "covid-19");

// cek koneksi
if (!$konek) {
    die("koneksi gagal: " . mysqli_connect_error());
}

// TAMBAH DATA 
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $umur  = $_POST['umur'];

    mysqli_query($konek, "INSERT INTO siswa (nama, kelas, umur)
                        VALUES ('$nama', '$kelas', '$umur')");
    header("Location: index.php");
}

// HAPUS DATA \\
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($konek, "DELETE FROM siswa WHERE id='$id'");
    header("Location: index.php");
}

// AMBIL DATA EDIT \\
$edit = false;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $ambil = mysqli_query($konek, "SELECT * FROM siswa WHERE id='$id'");
    $dataEdit = mysqli_fetch_assoc($ambil);

    $nama  = $dataEdit['nama'];
    $kelas = $dataEdit['kelas'];
    $umur  = $dataEdit['umur'];
    $edit  = true;
}

// UPDATE DATAAA \\
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $umur  = $_POST['umur'];

    mysqli_query($konek, "UPDATE siswa
                        SET nama='$nama', kelas='$kelas', umur='$umur'
                        WHERE id='$id'");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Sederhana Data siswa</title>
</head>
<body>

<h2><?= $edit ? "Edit Data Siswa" : "Input Data Siswa"; ?></h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit ? $id : ''; ?>">

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $edit ? $nama : ''; ?>" required><br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" value="<?= $edit ? $kelas : ''; ?>" required><br><br>

    <label>Umur</label><br>
    <input type="number" name="umur" value="<?= $edit ? $umur : ''; ?>" required><br><br>

    <?php if ($edit) { ?>
        <button type="submit" name="update">Update</button>
        <a href="index.php">Batal</a>
    <?php } else { ?>
        <button type="submit" name="simpan">Simpan</button>
    <?php } ?>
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
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['kelas']; ?></td>
    <td><?= $d['umur']; ?></td>
    <td>
        <a href="?edit=<?= $d['id']; ?>">Edit</a> | 
        <a href="?hapus=<?= $d['id']; ?>" onclick="return confirm('Yakin Hapus Datanya?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>