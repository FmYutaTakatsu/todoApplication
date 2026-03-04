<?php
// JSONとして出力するヘッダーを設定
header('Content-Type: application/json; charset=utf-8');
include "dataBaseInfomation.php";

class TodoItem extends DataBaseInfomation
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

    public function getTodoItemList()
    {
        try {
            $sql = $this->pdo->prepare("SELECT * FROM todo_entity");
            
            // 実行
            $sql->execute();

            $results = $sql->fetchAll(PDO::FETCH_ASSOC);

            $json = json_encode($results, JSON_UNESCAPED_UNICODE);
            echo $json;
        } catch (PDOException $e) {
            http_response_code(500);
            $json = json_encode(["error" => $e->getMessage()]);
            echo $json;
        }
    }
}

$sql = new TodoItem();
$sql->getTodoItemList();
?>