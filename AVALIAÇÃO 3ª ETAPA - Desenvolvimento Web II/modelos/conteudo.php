<?php
require_once 'config/conexao.php';

class ContentModel {
    protected $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function createPost($userId, $content) {
        return $this->db->prepare("INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)")
                        ->execute([$userId, $content]);
    }

    public function getFeed($userId) {
        $sql = "SELECT p.*, u.nome, u.username, 
                (SELECT caminho FROM imagens_perfil WHERE usuario_id = u.id ORDER BY data_upload DESC LIMIT 1) as author_pic
                FROM posts p
                JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.usuario_id = ? 
                OR p.usuario_id IN (SELECT seguido_id FROM seguidores WHERE seguidor_id = ?)
                ORDER BY p.data_criacao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public function toggleLike($userId, $postId) {

        $check = $this->db->prepare("SELECT id FROM curtidas_reais WHERE usuario_id=? AND post_id=?");
        $check->execute([$userId, $postId]);

        if ($check->rowCount() > 0) {
            $this->db->prepare("DELETE FROM curtidas_reais WHERE usuario_id=? AND post_id=?")->execute([$userId, $postId]);
            $this->db->prepare("UPDATE posts SET curtidas = GREATEST(curtidas - 1, 0) WHERE id=?")->execute([$postId]);
        } else {
            $this->db->prepare("INSERT INTO curtidas_reais (usuario_id, post_id) VALUES (?, ?)")->execute([$userId, $postId]);
            $this->db->prepare("UPDATE posts SET curtidas = curtidas + 1 WHERE id=?")->execute([$postId]);
        }
    }

    public function hasLiked($userId, $postId) {
        $stmt = $this->db->prepare("SELECT id FROM curtidas_reais WHERE usuario_id=? AND post_id=?");
        $stmt->execute([$userId, $postId]);
        return $stmt->rowCount() > 0;
    }
}
?>