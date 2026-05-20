
<?php
$switch=isset($_GET['switch'])? $_GET['switch']:"";
if($switch==""){
    if(isset($_POST['bcari'])){
        $keyword=$_POST['tcari'];
        $datasiswa="SELECT * FROM tb_siswa 
        LEFT JOIN tb_kelas ON tb_siswa.id_kelas = tb_kelas.id_kelas 
        LEFT JOIN tb_jurusan ON tb_siswa.id_jurusan = tb_jurusan.id_jurusan 
        where nama like '%$keyword%' or nis like'%$keyword%'";
    }else{
        $datasiswa="SELECT * FROM tb_siswa 
        LEFT JOIN tb_kelas ON tb_siswa.id_kelas = tb_kelas.id_kelas 
        LEFT JOIN tb_jurusan ON tb_siswa.id_jurusan = tb_jurusan.id_jurusan";
    }
?>
<div class="siswa-form">
    <h2>Data Siswa</h2>
</div>
<div class="siswa">
<form action="" method="post">
    <a href="?page=DataSiswa&switch=addsiswa"><input type="button" class="tambah-data" value="Tambah Data++"></a>
    <input type="text" class="cari" name="tcari" placeholder="Search.....">
    <a href="?page=DataSiswa"><input type="submit" name="bcari" class="btn-cari" value="Search"></a>
    <a href="?page=DataSiswa"><input type="submit" class="btn-reset" value="Reset"></a>
</form>
<table width="65%"class="table-data" border="1">
    <tr align="center">
        <th class="th-siswa">No</th>
        <th class="th-siswa">NIS</th>
        <th class="th-siswa">Nama</th>
        <th class="th-siswa">Kelas</th>
        <th class="th-siswa">Jurusan</th>
        <th colspan="2" class="th-siswa">Option</th>
</tr>
<?php
$no=1;
$result=mysqli_query($conn,$datasiswa);
while($data=mysqli_fetch_array($result)){
    $warna=($no%2==1)?"White":"#eee";
?>
<tr align="center" bgcolor=<?php echo$warna?>>
    <td class="td"><?php echo$no++?></td>
    <td class="td"><?php echo$data['nis']?></td>
    <td class="td"><?php echo$data['nama']?></td>
    <td class="td"><?php echo$data['kelas']?></td>
    <td class="td"><?php echo$data['jurusan']?></td>
    <td class="td" width="10%"><a href="?page=DataSiswa&nis=<?=$data['nis'];?>&switch=update"><input type="button" class="btn-update" value="Update"></a></td>
    <td class="td" width="10%"><a href="?page=DataSiswa&nis=<?=$data['nis'];?>&switch=hapus"><input type="button" class="btn-delate"  value="Delate"></a></td>
</tr>
</div>
<?php
}
?>
</table>
<?php

//form tambah data
}elseif($switch=="addsiswa"){
?>
<form class="form"action="" method="POST">
    <h2>SISWA</h2>
    <table border="0">
        <tr>
            <td>NIS</td>
            <td>:</td>
            <td><input type="text" name="Nis" required ></td>
</tr>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td><input type="text" name="Nama" required ></td>
</tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td><select name="kelas">
                        <option>--pilih--</option>
                        <?php
                        //kelas
                        $query= mysqli_query($conn,"SELECT * from tb_kelas");
                        while($data = mysqli_fetch_array($query)){
                            echo"<option value=$data[id_kelas]> $data[kelas] </option>";
                        }
                        ?>
            </select></td>
</tr>
        <tr>
            <td>Jurusan</td>
            <td>:</td>
            <td><select name="jurusan">
                        <option>--pilih--</option>
                        <?php
                        //kelas
                        $query= mysqli_query($conn,"SELECT * from tb_jurusan");
                        while($data = mysqli_fetch_array($query)){
                            echo"<option value=$data[id_jurusan]> $data[jurusan] </option>";
                        }
                        ?>
            </select></td>
</tr>
        <tr>
            <td colspan="3" align="right"><input type="submit" class="tambah"  name="submit" value="Tambah"></td>
</tr>
</table>
</form>

<?php
//insert data
if(isset($_POST['submit'])){
    $nis=$_POST['Nis'];
    $nama=$_POST['Nama'];
    $kelas=$_POST['kelas'];
    $jurusan=$_POST['jurusan']; 
    $cek=mysqli_num_rows(mysqli_query($conn,"SELECT * from tb_siswa where nis='$nis'"));

    if($cek==0){
        $proses = mysqli_query($conn, "INSERT into tb_siswa(nis, nama, id_kelas,id_jurusan) 
        values('$nis', '$nama', '$kelas','$jurusan')");
    if($proses){
        ?><script>alert("data berhasil di tambah");window.location="?page=DataSiswa";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil ditambah");window.location="?page=DataSiswa";</script>
        <?php
    }
    }else{
        ?><script>alert("nis sudah terdaftar");window.location="?page=DataSiswa";
        </script>
        <?php
    }
}?>

<?php
//update
}elseif($switch=="update"){
    $nis=$_GET['nis'];
    //menyimpan data
    $query=mysqli_query($conn,"SELECT * FROM tb_siswa 
    LEFT JOIN tb_kelas ON tb_siswa.id_kelas = tb_kelas.id_kelas 
    LEFT JOIN tb_jurusan ON tb_siswa.id_jurusan = tb_jurusan.id_jurusan");
    $simpan=mysqli_fetch_array($query);
    //mengecek nis 
    $ceknis=mysqli_num_rows(mysqli_query($conn,"SELECT * from tb_siswa WHERE nis='$nis'"));
    if($ceknis!=0||$ceknis!==null){
        $cari=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * from tb_siswa where nis='$nis'"));
    ?>
    
<form class="form" action="" method="POST">
    <h2>SISWA</h2>
        <table>
            <tr>
                <td>NIS</td>
                <td>:</td>
                <td><input type="text" name="Nis" value="<?=$cari['nis'];?>"disable/>
            </tr>
            <tr>
                <td>Nama:</td>
                <td>:</td>
                <td><input type="text" name="nama" value="<?=$cari['nama'];?>"autocomplete="off"/>
            </tr>
            <tr>
                <td>Kelas:</td>
                <td>:</td>
                <td><select name="kelas">
                        <?php
                        echo"<option value=$simpan[id_kelas]> $simpan[kelas] </option>";
                        $query= mysqli_query($conn,"SELECT * from tb_kelas");
                        while($data = mysqli_fetch_array($query)){
                            echo"<option value=$data[id_kelas]> $data[kelas] </option>";
                        }
                        ?>
                        </select>
                </td>
                <tr>
                    <td>Jurusan</td>
                    <td>:</td>
                    <td><select name="jurusan">     
                            <?php
                            echo"<option value=$simpan[id_jurusan]> $simpan[jurusan] </option>";
                            $query= mysqli_query($conn,"SELECT * from tb_jurusan");
                            while($data = mysqli_fetch_array($query)){
                            echo"<option value=$data[id_jurusan]> $data[jurusan] </option>";
                            }
                            ?>
                        </select>
                </td>

            </tr>
            <tr>
                <td colspan="3" align="right"><input type="submit" class="tambah"  name="ubah" value="Update"></td>
            </tr>
        </table>
</form>

<?php
//update data
if(isset($_POST['ubah'])){
    $nama=$_POST['nama'];
    $kelas=$_POST['kelas']; 
    $jurusan=$_POST['jurusan'];
    $ubah=mysqli_query($conn,"UPDATE tb_siswa SET nama='$nama',id_kelas='$kelas',id_jurusan='$jurusan' 
    WHERE nis='$nis'"); 
    if($ubah){
        ?><script>alert("data siswa berhasil di ubah");window.location="?page=DataSiswa";</script><?php
    }else{
        ?><script>alert("data siswa tidak berhasil di ubah");window.location="?page=DataSiswa";</script><?php
    }
}
}else{
    ?><script>alert("data siswa tidak ditemukan");window.location="?page=DataSiswa";</script><?php
}//End Update

//hapus data siswa
}elseif($switch=="hapus"){
    $nis=$_GET['nis'];
    $hapus=mysqli_query($conn,"DELETE FROM tb_siswa WHERE nis='$nis'");
    if($hapus){
        ?><script>alert("data siswa berhasil di hapus");window.location="?page=DataSiswa";</script><?php
    }else{
        ?><script>alert("data siswa tidak berhasil di hapus");window.location="?page=DataSiswa";</script><?php
    }
}else{
    echo"switch not found";
}
?>

</body>
</html>
