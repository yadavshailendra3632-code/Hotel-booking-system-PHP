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

$contact_q = "SELECT * FROM `contact_details` WHERE `sr_no` = ?";
$values = [1];

$contact_r = mysqli_fetch_assoc(select($contact_q, $values, 'i'));

print_r($contact_r);
?>
