
<td align="center"width="1%" bgcolor="darkturquoise">
</td> </tr>
<?php
    $sql1 = mysqli_query($conn, "SELECT count(*) as total from tb_siswa");
    $result1 = mysqli_fetch_array($sql1);

    $sql2 = mysqli_query($conn, "SELECT count(*) as total from tb_kelas");
    $result2 = mysqli_fetch_array($sql2);

    $sql3 = mysqli_query($conn, "SELECT count(*) as total from tb_jurusan");
    $result3 = mysqli_fetch_array($sql3);
    ?>
<tr>
  <td colspan="2" class="pembungkus-utama">
    <div class="pembungkus2">
      <div class="pembungkus1">
        <div class="db-dashboard">Dashboard</div>
        <a class="navigation" href="?page=Dashboard"><div class="klik">klik Here for Details!!</div></a>
      </div>

      <div class="pembungkus1">
          <div class=db-siswa>Siswa
          <div class="number"><?php echo$result1['total']?></div></div>
          <a class="navigation" href="?page=DataSiswa"><div class="klik">klik Here for Details!!</div></a>
      </div>

      <div class="pembungkus1">
          <div class=db-kelas>kelas
          <div class="number"><?php echo$result2['total']?></div></div>
          <a class="navigation" href="?page=DataKelas"><div class="klik">klik Here for Details!!</div></a>
      </div>

      <div class="pembungkus1">
          <div class=db-jurusan>Jurusan
          <div class="number"><?php echo$result3['total']?></div></div>
          <a class="navigation" href="?page=DataJurusan"><div class="klik">klik Here for Details!!</div></a>
      </div>

</div>
  </td>
</tr>
<tr align="center"height="70%" class="body">
      <td colspan="3">