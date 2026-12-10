
<?php
class Database
{
    private $host = "localhost";
    private $dbname = "penyewaan_lapangan_futsal";
    private $username = "root";
    private $password = "";

    public function getKoneksi()
    {
        try {
            $db = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $db;
        } catch (PDOException $e) {
            die("Koneksi database gagal. Periksa pengaturan MySQL.");
        }
    }
}

$database = new Database();
$db = $database->getKoneksi();
?>
