<?php
$var = $_POST['idt'] ?? '';
include ('../incl/koneksi.php');
$result = mysqli_query($db_link,"select konten from template_surat where id='$var'");
$data = db_fetch_array($result);
echo $data["konten"];
?>