<?php
if (session_id() === "") {
    session_start();
}

if (!isset($_SESSION["3ohda_userstate"])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION["3ohda_userstate"] !== "admin") {
    http_response_code(403);
    die("هذه الصفحة متاحة للمدير فقط.");
}

// Release PHP session file lock early for read-only dashboard/log requests
session_write_close();

require_once __DIR__ . "/../config/database_config.php";

function dashboardConnect() {
    global $db_hostname, $user, $password, $db_dbname;
    $connection = mysqli_connect($db_hostname, $user, $password, $db_dbname);
    if (!$connection) {
        die("Unable to connect to the dashboard database: " . mysqli_connect_error());
    }
    if (!mysqli_set_charset($connection, "utf8")) {
        $error = mysqli_error($connection);
        mysqli_close($connection);
        die("Unable to set dashboard database character set: " . $error);
    }
    return $connection;
}

function dashboardFetchRows($connection, $sql) {
    $result = mysqli_query($connection, $sql);
    if (!$result) {
        die("Dashboard query failed: " . mysqli_error($connection));
    }
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);
    return $rows;
}

function dashboardEscape($connection, $value) {
    return mysqli_real_escape_string($connection, $value);
}
