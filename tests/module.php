<?php

ini_set("display_errors",1);

include("../vendor/autoload.php");

use Helpers\Auth;
use Helpers\HTTP;

use Libs\Database\MySQL;
use Libs\Database\UsersTable;

use Faker\Factory as Faker;

Auth::check();
HTTP::redirect();

$mysql = new MySQL;
$mysql->connect();

$userstable = new UsersTable;
$userstable->insert();

