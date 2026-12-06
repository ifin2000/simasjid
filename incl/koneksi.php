<?php
/*
 * Koneksi database + lapisan kompatibilitas PHP 8.4
 * -------------------------------------------------
 * Sejak PHP 8.1 mysqli melempar mysqli_sql_exception dan mengubah nilai balik
 * mysqli_query() menjadi exception, sehingga alur "if ($result) { ... } else { ... }"
 * pada aplikasi lama tidak lagi berjalan. mysqli_report(MYSQLI_REPORT_OFF)
 * mengembalikan perilaku lama (return false bila query gagal).
 */
if (function_exists('mysqli_report')) {
	mysqli_report(MYSQLI_REPORT_OFF);
}

$dbName = 'db_simasjid'; // nama database
$dbUser = 'root';
$dbPass = '123456';
$dst = ''; //Untuk folder simpan album
$db_link = mysqli_connect('localhost', $dbUser, $dbPass, $dbName);
if (!$db_link){
	echo 'Tidak dapat terhubung ke database';
	// PHP 8: mysqli_query(false, ...) berakibat TypeError (fatal),
	// jadi eksekusi dihentikan bila koneksi gagal.
	exit;
}

/*
 * Helper fetch yang aman terhadap PHP 8.4.
 * mysqli_fetch_array(false) menghasilkan TypeError (fatal) di PHP 8,
 * sedangkan pada PHP 7 hanya warning. Helper di bawah mengembalikan null
 * bila query gagal sehingga loop "while ($row = ...)" tetap berhenti normal.
 */
if (!function_exists('db_fetch_array')) {
	function db_fetch_array($result, $mode = MYSQLI_BOTH)
	{
		return ($result instanceof mysqli_result) ? mysqli_fetch_array($result, $mode) : null;
	}
}
if (!function_exists('db_fetch_assoc')) {
	function db_fetch_assoc($result)
	{
		return ($result instanceof mysqli_result) ? mysqli_fetch_assoc($result) : null;
	}
}
if (!function_exists('db_fetch_row')) {
	function db_fetch_row($result)
	{
		return ($result instanceof mysqli_result) ? mysqli_fetch_row($result) : null;
	}
}
if (!function_exists('db_num_rows')) {
	function db_num_rows($result)
	{
		return ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
	}
}

/* Ambil nilai aman dari superglobal (menghindari warning "Undefined array key"). */
if (!function_exists('inp_get')) {
	function inp_get($key, $default = '')
	{
		return $_GET[$key] ?? $default;
	}
}
if (!function_exists('inp_post')) {
	function inp_post($key, $default = '')
	{
		return $_POST[$key] ?? $default;
	}
}
?>
