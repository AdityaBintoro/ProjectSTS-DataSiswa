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
    $datasiswa= mysqli_query($conn,"SELECT * from tb_jurusan");

?>
<div class="jurusan-form">
    <h2>Data Jurusan</h2>
</div>
<div class="jurusan">
<p><a href="?page=DataJurusan&switch=addjurusan"><input type="button" class="tambah-data" value="Tambah Data++"></a></p>
<table width="65%"class="table-data" border="1">
    <tr align="center">
        <th class="th-jurusan">No</th>
        <th class="th-jurusan">Jurusan</th>
        <th colspan="2" class="th-jurusan">Option</th>
</tr>
<?php
$no=1;
while($data=mysqli_fetch_array($datasiswa)){
    $warna=($no%2==1)?"White":"#eee";
?>
<tr align="center" bgcolor=<?php echo$warna?>>
    <td class="td"><?php echo$no++?></td>
    <td class="td"><?php echo$data['jurusan']?></td>
    <td class="td" width="10%"><a href="?page=DataJurusan&id=<?=$data['id_jurusan'];?>&switch=update"><input type="button" class="btn-update" value="Update"></a></td>
    <td  class="td" width="10%"><a href="?page=DataJurusan&id=<?=$data['id_jurusan'];?>&switch=hapus"><input type="button" class="btn-delate"  value="Delate"></a></td>
</tr>
</div>
<?php
}
?>
</table>
<?php
//tambah data
}elseif($switch=="addjurusan"){
?>
<form class="form" action="" method="POST">
<h2 align="center">JURUSAN</h2>
    <table>
        </tr>
        <tr>
            <td>Jurusan</td>
            <td>:</td>
            <td><input type="text" name="jurusan"></td>
        </tr>
        <tr>
            <td colspan="3" align="right"><input type="submit" name="tambah" class="tambah"value="Tambah"></td>
        </tr>
    </table>
</form>
<?php
if(isset($_POST['tambah'])){
    $jurusan=$_POST['jurusan'];
    $tambah=mysqli_query($conn,"INSERT into tb_jurusan(jurusan) values ('$jurusan')");
    if($tambah){
        ?><script>alert("data berhasil di tambah");window.location="?page=DataJurusan";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil ditambah");window.location="?page=DataJurusan";</script>
        <?php
    }
}
//update data
}elseif($switch=="update"){
    $id=$_GET['id'];
    $query= mysqli_query($conn,"SELECT * from tb_jurusan");
    $data=mysqli_fetch_array($query);
?>
<form class="form" action="" method="POST">
<h2 align="center">JURUSAN</h2>
    <table>
        <tr>
            <td>Jurusan</td>
            <td>:</td>
            <td><input type="text" value="<?=$data['jurusan']?>" name="Jurusan"></td>
        </tr>
        <tr>
            <td colspan="3" align="right"><input type="submit" name="ubah" class="tambah" value="Update"></td>
        </tr>
    </table>
</form>
<?php
if(isset($_POST['ubah'])){
    $jurusan=$_POST['Jurusan'];
    $ubah=mysqli_query($conn,"UPDATE tb_jurusan set jurusan='$jurusan' where id_jurusan='$id'");
    if($ubah){
        ?><script>alert("data berhasil di ubah");window.location="?page=DataJurusan";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil di ubah");window.location="?page=DataJurusan";</script>
        <?php
    }
}//end update

//hapus data
}elseif($switch=="hapus"){
    $id=$_GET['id'];
    $hapus=mysqli_query($conn,"DELETE from tb_jurusan where id_jurusan='$id'");
    if($hapus){
        ?><script>alert("data berhasil di hapus");window.location="?page=DataJurusan";</script>
        <?php
    }else{
        ?><script>alert("data tidak berhasil di hapus");window.location="?page=DataJurusan";</script>
        <?php
    }
}
?>


</body>
</html>