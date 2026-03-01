<?php

include("./../vendor/autoload.php");

use Libs\Database\MySQL;

$mysql = new MySQL;
$result = $mysql->connect();

$statement = $result->query("SELECT * FROM roles");
$role = $statement->fetchAll();
print_r($role);