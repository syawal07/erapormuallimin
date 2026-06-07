<?php
//Script ini dibuat untuk reset password secara kode
/***
** @author edudimas1@gmail.com (Mas Edu Bae)
** @modul Reset Password
**/

$katakunci = $_GET['katakunci'];
if(empty($katakunci) || !$katakunci){
	echo 'Masukan parameter dahulu';
} else {
	$buat_pass = password_hash($katakunci, PASSWORD_DEFAULT);

	echo $buat_pass;
}
