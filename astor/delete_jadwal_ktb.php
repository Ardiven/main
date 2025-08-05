<?php
include "connect.php";

mysqli_query($con, "DELETE FROM jadwal WHERE id='" . $_POST['id'] . "'");
$a = "Data Berhasil Diupdate";
