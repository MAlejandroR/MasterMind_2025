<?php
$password = "12345678";
$firma1 = password_hash($password, PASSWORD_DEFAULT); ;
$firma2 = password_hash($password, PASSWORD_DEFAULT); ;
$firma3 = password_hash($password, PASSWORD_DEFAULT); ;

echo $firma1;
echo "<br />";
echo $firma2;
echo "<br />";
echo $firma3;
echo "<br />";

$ok = password_verify($password, $firma1);
if ($ok) {
echo "<h1>Password correcta</h1>";
}
$ok = password_verify($password, $firma2);
if ($ok) {
echo "<h1>Password correcta</h1>";
}
$ok = password_verify($password, $firma3);
if ($ok) {
echo "<h1>Password correcta</h1>";
}

