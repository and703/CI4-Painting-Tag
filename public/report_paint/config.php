<?php

$host = "10.130.223.26"; /* Host name */
$user = "painting"; /* User */
$password = "Pirelli007"; /* Password */
$dbname = "pcs"; /* Database name */

$con = mysqli_connect($host, $user, $password,$dbname);
// Check connection
if (!$con) {
 die("Connection failed: " . mysqli_connect_error());
}
