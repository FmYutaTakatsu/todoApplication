<?php
include "dataBaseInfomation.php";

class Delete extends DataBaseInfomation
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

    public function executeDelete($id)
    {
        try {
            $sql = $this->pdo->prepare("DELETE FROM todo_entity WHERE id = :id");
            
            // 値をバインド
            $sql->bindValue(":id", $id);

            // 実行
            $sql->execute();

            echo $sql->rowCount();

        } catch (PDOException $e) {
            parent::errorLog($e);
        }
    }
}

$sql = new Delete();
$id = $_GET["id"];

$sql->executeDelete($id);
?>