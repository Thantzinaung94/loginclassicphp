<?php

namespace Libs\Database;


use PDOException;

class UsersTable 
{
    private $db;

    public function __construct(MySQL $sql)
    {
        $this->db = $sql->connect();
    }

    public function alluser(){
        $statement = $this->db->query(
            "SELECT users.*, roles.name AS role
            FROM users LEFT JOIN roles
            ON users.role_id = roles.id"
        );
        return $statement->fetchAll();
    }

    public function find($email,$password)
    {
        try{
            $statement = $this->db->prepare(
                "SELECT * FROM users WHERE email=:email AND password=:password"
            );

            $statement->execute(["email"=>$email, "password"=>$password]);

            return $statement->fetch();
            
        }catch(PDOException $e)
        {
            echo $e->getMessage();
        }
    }

    public function insert($data)
    {   
        try{
            $statement = $this->db->prepare(
                "INSERT INTO users(name,email,phone,address,password,created_at)
                VALUES(:name, :email, :phone, :address, :password, NOW())"
            );

            $statement->execute($data);

            return $this->db->lastInsertId();

        }catch(PDOException $e)
        {
            echo $e->getMessage();
            exit();
        }
    }

    public function uploadPhoto($id, $photo)
    {
        try{
            $statement = $this->db->prepare("UPDATE users SET photo=:photo WHERE id=:id");
            $statement->execute(["id"=>$id, "photo"=>$photo]);
            return $statement->rowCount();
            
        }catch(PDOException $e){
            echo $e->getMessage();
        }
    }

    public function suspend($id){
        $statement = $this->db->prepare("UPDATE users SET suspended=1 WHERE id=:id");
        $statement->execute(["id"=>$id]);
        return $statement->rowCount();
    }

    public function unsuspend($id){
        $statement = $this->db->prepare("UPDATE users SET suspended=0 WHERE id=:id");
        $statement->execute(["id"=>$id]);
        return $statement->rowCount();
    }

    public function userdelete($id){
        $statement = $this->db->prepare("DELETE FROM users WHERE id=:id");
        $statement->execute(["id"=>$id]);
        return $statement->rowCount();
    }

    public function changeRow($id, $role){
        $statement = $this->db->prepare("UPDATE users SET role_id=:role_id WHERE id=:id");
        $statement->execute(["id"=>$id, "role_id"=>$role]);
        return $statement->rowCount();
    }
}