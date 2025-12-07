<?php
require_once 'config/conexao.php';

class UserModel {
    protected $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function register($data) {
        $check = $this->db->prepare("SELECT id FROM usuarios WHERE email = ? OR username = ?");
        $check->execute([$data['email'], $data['username']]);
        if ($check->rowCount() > 0) return false;

        $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nome'], $data['username'], $data['email'], 
            password_hash($data['senha'], PASSWORD_DEFAULT), 
            $data['birth'], $data['gender']
        ]);
    }

    public function authenticate($email, $password) {

        $sql = "SELECT u.*, 
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY data_upload DESC LIMIT 1) as current_pic 
                FROM usuarios u WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['senha'])) {
            return $user;
        }
        return false;
    }

    public function getUserById($id) {
        $sql = "SELECT u.*, 
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY data_upload DESC LIMIT 1) as current_pic 
                FROM usuarios u WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function verificarDuplicidade($username, $meuId) {
        $sql = "SELECT id FROM usuarios WHERE username = ? AND id != ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username, $meuId]);
        return $stmt->rowCount() > 0;
    }

    public function updateUser($id, $nome, $user, $gen) {
        return $this->db->prepare("UPDATE usuarios SET nome=?, username=?, genero=? WHERE id=?")
                        ->execute([$nome, $user, $gen, $id]);
    }

    public function logImage($userId, $path) {
        return $this->db->prepare("INSERT INTO imagens_perfil (usuario_id, caminho) VALUES (?, ?)")
                        ->execute([$userId, $path]);
    }

    public function searchUsers($term, $myId) {
        $sql = "SELECT u.*, 
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY data_upload DESC LIMIT 1) as current_pic
                FROM usuarios u 
                WHERE (nome LIKE ? OR username LIKE ?) AND id != ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["%$term%", "%$term%", $myId]);
        return $stmt->fetchAll();
    }

    public function toggleFollow($me, $target) {
        if ($this->isFollowing($me, $target)) {
            $this->db->prepare("DELETE FROM seguidores WHERE seguidor_id=? AND seguido_id=?")->execute([$me, $target]);
        } else {
            $this->db->prepare("INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)")->execute([$me, $target]);
        }
    }

    public function isFollowing($me, $target) {
        $stmt = $this->db->prepare("SELECT id FROM seguidores WHERE seguidor_id=? AND seguido_id=?");
        $stmt->execute([$me, $target]);
        return $stmt->rowCount() > 0;
    }
}
?>