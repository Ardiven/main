<?php  
    include('connect.php');
    $data = json_decode(file_get_contents('php://input'), true);

    $nrp = $data['nrp'];

    
    $stmt = mysqli_prepare($con, "SELECT ruangan FROM kelompok k join astor a on a.id_kelompok = k.id WHERE a.nrp = ?");
    mysqli_stmt_bind_param($stmt, "s", $nrp);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $ruangan = mysqli_fetch_assoc($result);
    echo $ruangan['ruangan'];
    mysqli_stmt_close($stmt);
    
    
?>