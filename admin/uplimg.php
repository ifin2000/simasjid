<?php
$lokasi_file = ($_FILES['filename3']['tmp_name'] ?? '');
$namfile = ($_FILES['filename3']['name'] ?? '');
$direktori   = "img_pesan/" . $namfile;
$move = ($lokasi_file !== '') ? move_uploaded_file($lokasi_file, $direktori) : false;
if ($move) {
    // code...
    echo "success";
} else {
    echo "GAGAL";
}
?>