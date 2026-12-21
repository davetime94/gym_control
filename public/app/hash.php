<?php

$pass= "cacamagica00";
$passwordHash = password_hash($pass, PASSWORD_DEFAULT);

ECHO $passwordHash;
?>