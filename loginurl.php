<?php 
session_start();
include_once('db_connect.php');
$user = new database();

$msg="";
$akun="";
//is_login bernilai true, atau browser tidak di tutup 
if(isset($_SESSION['is_login']))
{
	header("location:lembaga/index.php");	
}
$login = $user->url($_GET['id']);
    if ($login)
    {
        // Login Success
		header("location:lembaga/index.php");      
    }
    else
    {
        echo "<h4>Tidak Ada Akses....!</h4>";
    }
?>