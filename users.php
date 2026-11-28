<?php
require_once __DIR__ . '/database.php';

class user extends database {

    public function __construct() {
        parent::__construct();
    }

    public function getAllUsers() {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users ORDER BY id ASC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById($id) {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, role FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }

    public function createUser($nama, $email, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $nama, $email, $hashedPassword, $role);
        $result = $stmt->execute();

        $insertId = $this->conn->insert_id;

        $stmt->close();

        return $result ? $insertId : false;
    }

    public function updateUser($id, $nama, $email, $password = '', $role = null) {

        if ($role !== null && $password !== '') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET nama = ?, email = ?, password = ?, role = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "ssssi",
                $nama,
                $email,
                $hashedPassword,
                $role,
                $id
            );

        } elseif ($role !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET nama = ?, email = ?, role = ?
                 WHERE id = ?"
            );

            $stmt->bind_param("sssi", $nama, $email, $role, $id);

        } elseif ($password !== '') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET nama = ?, email = ?, password = ?
                 WHERE id = ?"
            );

            $stmt->bind_param("sssi", $nama, $email, $hashedPassword, $id);

        } else {
            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET nama = ?, email = ?
                 WHERE id = ?"
            );

            $stmt->bind_param("ssi", $nama, $email, $id);
        }

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function deleteUser($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    public function tambahLogin($id) {
        $stmt = $this->conn->prepare(
            "UPDATE users
             SET login_count = login_count + 1
             WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function getLoginCount($id) {
        $stmt = $this->conn->prepare(
            "SELECT login_count FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        return $row['login_count'] ?? 0;
    }
}
?>