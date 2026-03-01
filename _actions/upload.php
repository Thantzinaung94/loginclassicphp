<?php

ini_set("display_errors",1);

include("../vendor/autoload.php");

use Helpers\Auth;
use Helpers\HTTP;
use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$checkuser = Auth::check();


$name = $_FILES['photo']['name'];
$type = $_FILES['photo']['type'];
$tmp_name = $_FILES['photo']['tmp_name'];

if($type === "image/jpeg" || "image/jpg" || "image/png")
{
    move_uploaded_file($tmp_name,"./img/$name"); // insert photo into _actions/img/

    $checkuser->photo = $name; // change name of the photo

    $table = new UsersTable(new MySQL);
    $table->uploadPhoto($checkuser->id,$name);

    HTTP::redirect("/profile.php");

}else{
    HTTP::redirect("/profile.php","error=upload");
}
