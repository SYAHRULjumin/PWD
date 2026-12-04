<?php
session_start();
require_once 'auth.php';
require_once ('koneksi.php');
$hasil = mysqli_query($koneksi, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data mahasiswa</title>
    
    <style>
        body{
            font-family: arial;
        }
        table {
            border-collapse: collapse;
        }
        
        th {
            padding: 10px;
            background-color: blue;
            color: #cccccc;
        }
        td{
            padding: 5px;
        }
    </style>
</head>

<body>
    <h2>SELAMAT DATANG <?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna'); ?></h2>
    <h1>Data Mahasiswa</h1>
    <a href="form_anggota.php"> Tambah Anggota</a>
    <br><br>

    <form action="logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>
    <table border="1">
        <thead>
            <tr>
                <th>id</th>
                <th>no_anggota</th>
                <th>nama_lengkap</th>
                <th>email</th>
                <th>no_hp</th>
                <th>jenis_anggota</th>
                <th>alamat</th>
                <th>edit</th>
                <th>hapus</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            ?>
            <?php
            while ($row = mysqli_fetch_assoc($hasil)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['no_anggota']); ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['no_hp']); ?></td>
                    <td><?= htmlspecialchars($row['jenis_anggota']); ?></td>
                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                    <td>
                        <a href="edit_anggota.php?id=<?= $row['id']; ?>"><button>Edit</button></a>
                    </td>
                    <td>
                        <form action="hapus_anggota.php" method="post" onsubmit="return confirm('yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php }
            ; ?>
        </tbody>
    </table>
</body>

</html>