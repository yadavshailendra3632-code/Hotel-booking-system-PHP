<?php
$con = mysqli_connect('localhost', 'root', '', 'aphotel');

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}

function select($sql, $values, $datatypes) {
    global $con;
    $stmt = mysqli_prepare($con, $sql);
    if ($values) {
        mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

function selectAll($table) {
    global $con;
    $sql = "SELECT * FROM `$table`";
    $result = mysqli_query($con, $sql);
    return $result;
}

function insert($sql, $values, $datatypes) {
    global $con;
    $stmt = mysqli_prepare($con, $sql);
    if ($values) {
        mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    }
    if (mysqli_stmt_execute($stmt)) {
        $res = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        return $res;
    } else {
        mysqli_stmt_close($stmt);
        return false;
    }
}
?>
