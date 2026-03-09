<?php
// JSONとして出力するヘッダーを設定
header('Content-Type: application/json; charset=utf-8');
include "dataBaseInfomation.php";

class ContextTodoUpdate extends DataBaseInfomation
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

    public function updateContext(int $id, string $title,string $description)
    {
        try {
            $sql = $this->pdo->prepare("UPDATE todo_entity SET title = :title , description = :description WHERE id = :id");

            $sql->bindValue(":title", $title);
            $sql->bindValue(":description", $description);
            $sql->bindValue(":id", $id);

            // 実行
            $sql->execute();

            echo $sql->rowCount();

        } catch (PDOException $e) {
            parent::errorLog($e);
        }
    }
}

$sql = new ContextTodoUpdate();
$id = $_GET["id"];
$title = $_GET["title"];
$description = $_GET["description"];
$sql->updateContext($id, $title, $description);
?>