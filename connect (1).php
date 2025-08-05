<?php
if (!isset($_SESSION)) {
    session_start();
}

if (isset($_SESSION['nama'])) {
    $nama = $_SESSION['nama'];
}

$con = mysqli_connect("localhost", "tps_tps", "dbTPS@UKP", "tps_tps") or die(mysqli_error($con));

function connectUser()
{

    $server   = "localhost";
    $database = "tps_tps";
    $username = "tps_tps";
    $password = "dbTPS@UKP";

    mysqli_connect($server, $username, $password, $database);
}


function connectKTB($nama = false)
{
    $server   = "localhost";
    if ($nama == "calon_astor")
        $database = "tpspetra_ktb_calon_astor";
    else $database = "tpspetra_ktb_ee_grace";

    $username = "tps_tps";
    $password = "dbTPS@UKP";

    mysqli_connect($server, $username, $password, $database);
}
function connectEEG($nama = false)
{
    $server   = "localhost";
    if ($nama == "calon_astor")
        $database = "tpspetra_ktb_calon_astor";
    else $database = "tpspetra_ee_grace";

    $username = "tps_tps";
    $password = "dbTPS@UKP";

    mysqli_connect($server, $username, $password, $database);
}
connectUser();

//LOGIN
function checkLogin($username, $password, $jenis)
{
    global $con;
    $query = "select id from anggota where nama = '$username'";
    $key = mysqli_query($con, $query);
    $row = mysqli_num_rows($key);

    if ($row == 1) {
        $row = mysqli_fetch_array($key);
        $id_anggota = $row[0];
        echo $id_anggota;

        $query = "select * from hak_anggota where id_anggota = '$id_anggota' && id_hak = $jenis";
        $key = mysqli_query($con, $query);
        $row = mysqli_num_rows($key);
        echo $row;
    }
}

function get($namaTable, $where = false, $whereValue = false, $orderBy = false, $ascdesc = false)
{
    if ($where) {
        if ($orderBy) {
            if ($ascdesc) {
                $query = "select * from $namaTable where $where = $whereValue order by $orderBy $ascdesc";
                $key = mysql_query($query);
            } else {
                $query = "select * from $namaTable where $where = $whereValue order by $orderBy";
                $key = mysql_query($query);
            }
        } else {
            $query = "select * from $namaTable where $where = $whereValue";
            $key = mysql_query($query);
        }
    } else {
        $query = "select * from $namaTable";
        $key = mysql_query($query);
    }
    return $key;
}

function getTable($namaTable)
{
    $query = "select * from $namaTable";
    $key = mysql_query($query);
    return $key;
}

function getJadwalPerHari($idHari)
{
    $query = "select * from jadwal where id_hari = $idHari order by jam";
    $key = mysql_query($query);
    return $key;
}

function getJadwalKTB($nrp)
{
    $query = "select id_jadwal from ktb where nrp = $nrp";
    $key = mysql_query($query);
    $row = mysql_fetch_array($key);

    $query = "select * from jadwal where id = $row[0]";
    $key = mysql_query($query);
    return $key;
}

function getIdJadwal($idMentor)
{
    $query = "select id from mentor where id = $idMentor";
    $key = mysql_query($query);
    return $key;
}

function getNamaHari($idHari)
{
    $query = "select hari from hari where id = $idHari";
    $key = mysql_query($query);
    return $key;
}

function checkPilih($nrp)
{
    $query = "select count(*) from ktb where nrp = $nrp";
    $key = mysql_query($query);
    return $key;
}

function getPendaftar($id_jadwal)
{
    $query = "select count(*) from ktb where id_jadwal = $id_jadwal";
    $key = mysql_query($query);
    return $key;
}
