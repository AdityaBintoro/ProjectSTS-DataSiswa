<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
$switch=isset($_GET['switch'])? $_GET['switch']:"";
if($switch==""){
    $datasiswa= mysqli_query($conn,"SELECT * from tb_kelas 
    left join tb_jurusan on tb_kelas.id_jurusan=tb_jurusan.id_jurusan");

?>
<div class="kelas-form">
    <h2>Data Kelas</h2>
</div>
<div class="kelas">
<p><a href="?page=DataKelas&switch=addkelas"><input type="button" class="tambah-data" value="Tambah Data++"></a></p>
<table width="65%"class="table-data" border="1">
    <tr align="center">
        <th class="th-kelas">No</th>
        <th class="th-kelas">Kelas</th>
        <th class="th-kelas">Jurusan</th>
        <th colspan="2" class="th-kelas">Option</th>
</tr>
<?php
$no=1;
while($data=mysqli_fetch_array($datasiswa)){
    $warna=($no%2==1)?"White":"#eee";
?>
<tr align="center" bgcolor=<?php echo$warna?>>
    <td class="td"><?php echo$no++?></td>
    <td class="td"><?php echo$data['kelas']?></td>
    <td class="td"><?php echo$data['jurusan']?></td>
    <td class="td" width="10%"><a href="?page=DataKelas&id=<?=$data['id_kelas'];?>&switch=update"><input type="button" class="btn-update" value="Update"></a></td>
    <td class="td" width="10%"><a href="?page=DataKelas&id=<?=$data['id_kelas'];?>&switch=hapus"><input type="button" class="btn-delate"  value="Delate"></a></td>
</tr>
</div>
<?php
}
?>
</table>

<?php
//form tambah data
}elseif($switch=="addkelas"){
?>
    <form class="form" action="" method="POST">
    <h2 align="center">KELAS</h2>
        <table>
            <tr>
                <td>Kelas</td>
                <td>:</td>
                <td><input type="text" name="kelas" required></td>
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
                        </select>
                </td>
            </tr>
            <tr>
                <td colspan="3" align="right"><input type="submit" name="tambah" class="tambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
<?php
//insert data
if(isset($_POST['tambah'])){
    $kelas=$_POST['kelas'];
    $jurusan=$_POST['jurusan'];
    $sql=mysqli_query($conn,"INSERT INTO tb_kelas(kelas,id_jurusan) values ('$kelas','$jurusan')");
    if($sql){
        ?><script>alert("data berhasil di tambah");window.location="?page=DataKelas";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil ditambah");window.location="?page=DataKelas";</script>
        <?php
    }
}
?>

<?php
//update data
}elseif($switch=="update"){
    $id=$_GET['id'];
    $query= mysqli_query($conn,"SELECT * from tb_kelas 
    left join tb_jurusan on tb_kelas.id_jurusan=tb_jurusan.id_jurusan");
    $data=mysqli_fetch_array($query);
?>
<form class="form" action="" method="POST">
<h2 align="center">KELAS</h2>
        <table>
            <tr>
                <td>Kelas</td>
                <td>:</td>
                <td><input type="" name="kelas" value="<?=$data['kelas'];?>" required autocomplete="OFF"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td>:</td>
                <td><select name="jurusan">
                        <?php
                        //kelas
                        echo"<option value=$data[id_jurusan]> $data[jurusan] </option>";
                        $query= mysqli_query($conn,"SELECT * from tb_jurusan");
                        while($data = mysqli_fetch_array($query)){
                            echo"<option value=$data[id_jurusan]> $data[jurusan] </option>";
                        }
                        ?>
                        </select>
                </td>
            </tr>
            <tr>
                <td colspan="3" align="right"><input type="submit" name="update" class="tambah" value="Ubah"></td>
            </tr>
        </table>
    </form>
<?php
if(isset($_POST['update'])){
    $kelas=$_POST['kelas'];
    $jurusan=$_POST['jurusan'];
    $ubah=mysqli_query($conn,"UPDATE tb_kelas set kelas='$kelas',id_jurusan='$jurusan' WHERE id_kelas='$id'");
    if($ubah){
        ?><script>alert("data berhasil di ubah");window.location="?page=DataKelas";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil di ubah");window.location="?page=DataKelas";</script>
        <?php
    }
}
//end update

//hapus data 
}elseif($switch=="hapus"){
    $id=$_GET['id'];
    $hapus=mysqli_query($conn,"DELETE FROM tb_kelas where id_kelas='$id'");
    if($hapus){
        ?><script>alert("data berhasil di hapus");window.location="?page=DataKelas";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil di hapus");window.location="?page=DataKelas";</script>
        <?php
    }
}
?>
</body>
</html>