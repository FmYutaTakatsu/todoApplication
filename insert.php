<?php
include "dataBaseInfomation.php";

class Insert extends DataBaseInfomation
{
    public function __construct()
    {
        parent::__construct();
    }

    public function __destruct()
    {
        parent::__destruct();
        $sql = null;
    }

    public function executeInsert($title, $description)
    {
        try {
            $sql = $this->pdo->prepare('insert into todo_entity (title, description) values(?,?)');

            // 値をバインド
            $sql->bindValue(1, $title);
            $sql->bindValue(2, $description);

            // 実行
            $sql->execute();

            $lastId = $this->pdo->lastInsertId();
            echo $lastId;
        } catch (PDOException $e) {
            parent::errorLog($e);
        }
    }
}

$insert = new Insert();
$title = isset($_GET["title"]) ? $_GET["title"] : "test";
$description = isset($_GET["description"]) ? $_GET["description"] :"";

$insert->executeInsert($title, $description);
?>