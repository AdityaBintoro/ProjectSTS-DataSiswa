<?php
$page= isset($_GET["page"])? $_GET["page"]:"";

if($page =="Dashboard"||$page == ""){
    include ("content/Dashboard.php");
    
}elseif($page=="DataSiswa"){
    include ("content/siswa.php");
    
}elseif($page=="DataKelas"){
    include ("content/kelas.php");

}elseif($page=="DataJurusan"){
    include ("content/jurusan.php");
    
}else{
    echo"content not found";
    
}
?>