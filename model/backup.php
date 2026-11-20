<?php
class BACKUP{
    private $backupDir;

    public function __construct(){
        $this->backupDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . "backups" . DIRECTORY_SEPARATOR;
        if(!is_dir($this->backupDir)){
            mkdir($this->backupDir, 0777, true);
        }
    }

    public function taobackup(){
        $dbcon = DATABASE::connect();
        try{
            $tables = array();
            $result = $dbcon->query("SHOW TABLES");
            while($row = $result->fetch(PDO::FETCH_NUM)){
                $tables[] = $row[0];
            }

            $sqlScript = "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach($tables as $table){
                $createTableStmt = $dbcon->query("SHOW CREATE TABLE `" . $table . "`")->fetch(PDO::FETCH_NUM);
                $sqlScript .= "DROP TABLE IF EXISTS `" . $table . "`;\n";
                $sqlScript .= $createTableStmt[1] . ";\n\n";

                $rows = $dbcon->query("SELECT * FROM `" . $table . "`")->fetchAll(PDO::FETCH_NUM);
                foreach($rows as $row){
                    $sqlScript .= "INSERT INTO `" . $table . "` VALUES(";
                    $values = array();
                    foreach($row as $val){
                        if($val === null){
                            $values[] = "NULL";
                        }
                        else{
                            $values[] = $dbcon->quote($val);
                        }
                    }
                    $sqlScript .= implode(", ", $values) . ");\n";
                }
                $sqlScript .= "\n";
            }

            $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

            $filename = "backup_uistore_" . date("Y_m_d_His") . ".sql";
            $filepath = $this->backupDir . $filename;
            file_put_contents($filepath, $sqlScript);
            return $filename;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi tạo sao lưu: $error_message</p>";
            exit();
        }
    }

    public function laydanhsach(){
        $files = array();
        if(is_dir($this->backupDir)){
            $scanned = scandir($this->backupDir);
            foreach($scanned as $file){
                if($file !== "." && $file !== ".." && pathinfo($file, PATHINFO_EXTENSION) === "sql"){
                    $path = $this->backupDir . $file;
                    $files[] = array(
                        "tentep" => $file,
                        "kichthuoc" => round(filesize($path) / 1024, 2) . " KB",
                        "thoigian" => date("Y-m-d H:i:s", filemtime($path))
                    );
                }
            }
        }
        usort($files, function($a, $b){
            return strcmp($b["tentep"], $a["tentep"]);
        });
        return $files;
    }

    public function xoa($filename){
        $filename = basename($filename);
        $filepath = $this->backupDir . $filename;
        if(file_exists($filepath)){
            return unlink($filepath);
        }
        return false;
    }

    public function khoiphuc($filename){
        $filename = basename($filename);
        $filepath = $this->backupDir . $filename;
        if(!file_exists($filepath)){
            return false;
        }

        $dbcon = DATABASE::connect();
        try{
            $sql = file_get_contents($filepath);
            $dbcon->exec($sql);
            return true;
        }
        catch(PDOException $e){
            $error_message = $e->getMessage();
            echo "<p>Lỗi khôi phục: $error_message</p>";
            exit();
        }
    }
}
?>