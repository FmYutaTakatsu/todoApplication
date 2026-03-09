<?php
// JSONとして出力するヘッダーを設定
header('Content-Type: application/json; charset=utf-8');
class DataBaseInfomation
{
    // DB情報
    private $dsn = "mysql:host=localhost; dbname=todo; charset=utf8";
    private $username = "root";
    private $password = "";
    private $options = array(
        // 1. エラーモード: 例外をスローするように設定
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // 2. フェッチモード: カラム名をキーとする連想配列で取得
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // 3. プリペアドステートメントのエミュレーション: データベース側で処理
        PDO::ATTR_EMULATE_PREPARES => false,
        // 4. 文字コード指定 (MySQLの場合、DSNで指定しない場合)
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4'
    );
    protected $pdo;

    protected function __construct()
    {
        $this->pdo = new PDO($this->dsn, $this->username, $this->password, $this->options);
    }

    protected function __destruct()
    {
        $this->pdo = null;
    }

    protected function errorLog(PDOException $e){
        http_response_code(500);
        $json = json_encode(["error" => $e->getMessage()]);
        echo $json;
    }
}
?>