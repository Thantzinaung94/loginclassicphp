<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$table = new UsersTable(new MySQL);

$id = $table->insert(
        [
            "name" => "Thantzin",
            "email" => "thantzin@gmail.com",
            "phone" => "09234455",
            "address" => "Lanmadaw Township, Yangon",
            "password" => "password",
        ]
    );

    echo $id;