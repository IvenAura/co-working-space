<?php
include 'get_reservasi.php';
$data = mysqli_query($koneksi, "SELECT * FROM reservasi ORDER BY tanggal DESC");
?>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Pesan</th>
      <th>Tanggal</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['nama'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['pesan'] ?></td>
      <td><?= $row['tanggal'] ?></td>
      <td><?= ucfirst($row['status']) ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
