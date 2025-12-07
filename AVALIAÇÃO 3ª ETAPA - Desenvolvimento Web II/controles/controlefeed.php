<?php
require_once 'modelos/conteudo.php';
require_once 'utils/seguranca.php';

class PlatformController {
    private $model;

    public function __construct() {
        $this->model = new ContentModel();
    }

    public function post() {
        if (!isset($_SESSION['jb_session'])) header("Location: index.php");
        
        $content = Security::clean($_POST['body']);
        if ($content) {
            $this->model->createPost($_SESSION['jb_session']['id'], $content);
        }
        header("Location: home.php");
        exit;
    }

    public function like() {
        if (isset($_POST['pid'])) {
            $this->model->toggleLike($_SESSION['jb_session']['id'], $_POST['pid']);
        }
        header("Location: home.php");
        exit;
    }

    public function getStream() {
        if (!isset($_SESSION['jb_session'])) return [];
        return $this->model->getFeed($_SESSION['jb_session']['id']);
    }

    public function checkLiked($pid) {
        return $this->model->hasLiked($_SESSION['jb_session']['id'], $pid);
    }
}
?>