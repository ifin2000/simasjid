<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
require_once '../incl/dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$dompdf = new Dompdf();
$dompdf->set_option('fontHeightRatio', 0.75);

$var = $_GET['kode'] ?? '';
include ('../incl/koneksi.php');
$result = mysqli_query($db_link,"select isi_surat from persuratan where id='$var'");
$data = db_fetch_array($result);

$isi_surat = $data['isi_surat'] ?? '';
$dompdf->loadHtml($isi_surat);

$dompdf->setPaper('letter', 'portrait');

$dompdf->render();
$dompdf->stream();
?>