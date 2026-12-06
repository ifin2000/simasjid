<?php
    if ( !isset($_REQUEST['term']) )
    exit;
    $jbt = $_GET["var"] ?? '';
    include ('../incl/koneksi.php');
    $rs = mysqli_query($db_link,'select nama,jabatan from data_aktivis where jabatan!="" and nama like "%'. mysqli_real_escape_string($db_link,$_REQUEST['term']) .'%" order by nama asc limit 0,10');
    $data = array();
    if ( $rs && db_num_rows($rs) )
    {
        while( $row = db_fetch_array($rs) )
        {
            $data[] = array(
                'label' => $row['nama'] .' -> '. $row['jabatan'] ,
                'value' => $row['nama']
            );
        }
    }
    echo json_encode($data);
    flush();
?>