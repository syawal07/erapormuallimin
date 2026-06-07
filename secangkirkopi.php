<?php

//modul ini hanya untuk mengenerate random user
if(!empty($_GET['user'])){
    $password_gen = password_hash($_GET['user'], PASSWORD_DEFAULT);
    $json = ['status'=>'OK','msg'=>'Hasil Hash Password dari '.$_GET['user'].' : '.$password_gen];
} else {
    $json = ['status'=>'Failed','msg'=>'Password tidak bisa digenerate'];
    
}

echo json_encode($json);
