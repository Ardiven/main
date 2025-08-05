<?php
include "connect.php";

// $query = mysqli_query($con,"SELECT * FROM mentor WHERE email='".$_SESSION['username']."'"); // username = emailnya
// $row = mysqli_fetch_assoc($query);

mysqli_query($con, "INSERT INTO booking VALUES (DEFAULT, " . $_POST['id_jadwal'] . ", " . $_POST['id'] . ", 0)");
echo "Astor atas nama " . $_POST['nama'] . " berhasil dibooking";
