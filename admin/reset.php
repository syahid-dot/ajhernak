<?php
//specify the server name
$server_name = "localhost:3212";

//specify the username
$user_name = "root";

//specify the password - Here, the password is empty
$password = "";

//specify the database name
$database_name = "siakadponpes";

// Creating the connection by specifying the connection details
$connection = mysqli_connect($server_name, $user_name, $password, $database_name);

//delete record with id-3
$query = "CREATE TABLE `murid_berhenti` (
  `idber` int(11) NOT NULL AUTO_INCREMENT,
  `id_murid` int(11) NOT NULL,
  `tanggal` varchar(50) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  PRIMARY KEY (`idber`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1";

if (mysqli_multi_query($connection, $query)) {
  echo "record Add Successfully";
} else {
  echo "Error:" . mysqli_error($connection);
}

//close the connection
mysqli_close($connection);
?>