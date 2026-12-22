<?php

class ApiKey
{
    private $conn;
    private $table = "api_keys";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Create API Key
    public function create($userId, $apiName)
    {
        $apiKey = bin2hex(random_bytes(32));

        $query = "INSERT INTO " . $this->table . "
                  (user_id, api_name, api_key)
                  VALUES (:user_id, :api_name, :api_key)";

        $stmt = $this->conn->prepare($query);

        $success = $stmt->execute([
            ":user_id" => $userId,
            ":api_name" => $apiName,
            ":api_key" => $apiKey
        ]);

        return $success ? $apiKey : false;
    }

    // Get User API Keys
    public function getAll($userId)
    {
        $query = "SELECT id, api_name, api_key, status, created_at
                  FROM " . $this->table . "
                  WHERE user_id = :user_id
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ":user_id" => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Revoke API Key
    public function revoke($id, $userId)
    {
        $query = "UPDATE " . $this->table . "
                  SET status = 'revoked'
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ":id" => $id,
            ":user_id" => $userId
        ]);

        return $stmt->rowCount() > 0;
    }

    // Validate API Key
    public function validateKey($apiKey)
    {
        $query = "SELECT id, user_id, api_name, status
                  FROM " . $this->table . "
                  WHERE api_key = :api_key
                  AND status = 'active'";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ":api_key" => $apiKey
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
