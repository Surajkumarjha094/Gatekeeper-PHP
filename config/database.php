
<?php

class Database
{
    private $host;
    private $port;
    private $db_name;
    private $username;
    private $password;

    public $conn;

    public function __construct()
    {
        $this->host = getenv("DB_HOST") ?: "127.0.0.1";
        $this->port = getenv("DB_PORT") ?: "3307";
        $this->db_name = getenv("DB_NAME") ?: "gatekeeper_php";
        $this->username = getenv("DB_USER") ?: "root";
        $this->password = getenv("DB_PASSWORD") ?: "";
    }

    public function connect()
    {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            // Enable TLS for TiDB Cloud
            if (getenv("DB_SSL") === "true") {
                $options[PDO::MYSQL_ATTR_SSL_CA] =
                    "/etc/ssl/certs/ca-certificates.crt";

                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
            }

            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                $options
            );

            return $this->conn;

        } catch (PDOException $exception) {
            error_log("Database connection failed: " . $exception->getMessage());

            throw new RuntimeException(
                "Database connection failed.",
                0,
                $exception
            );
        }
    }
}
