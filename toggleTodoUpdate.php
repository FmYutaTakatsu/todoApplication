<?php
// JSONとして出力するヘッダーを設定
header('Content-Type: application/json; charset=utf-8');
include "dataBaseInfomation.php";

class ToggleTodoUpdate extends DataBaseInfomation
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

    public function updateIsCompleted(int $id, int $isCompleted)
    {
        try {
            $sql = $this->pdo->prepare("UPDATE todo_entity SET isCompleted = :isCompleted WHERE id = :id");

            $sql->bindValue(":isCompleted", $isCompleted);
            $sql->bindValue(":id", $id);

            // 実行
            $sql->execute();

            echo $sql->rowCount();

        } catch (PDOException $e) {
            parent::errorLog($e);
        }
    }
}

$sql = new ToggleTodoUpdate();
$id = $_GET["id"];
$isCompleted = $_GET["isCompleted"];
$sql->updateIsCompleted($id, $isCompleted);
?>