<?php
require_once 'modelos/usuario.php';
require_once 'utils/seguranca.php';

class AccessController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function login() {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $pass = $_POST['password'];

        if (!$email || !$pass) return "Preencha os campos.";

        $user = $this->model->authenticate($email, $pass);
        if ($user) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['jb_session'] = $user;
            header("Location: home.php");
            exit;
        }
        return "Acesso negado.";
    }

    public function signup() {
        $data = [
            'nome' => Security::clean($_POST['name'] ?? ''),
            'username' => Security::clean($_POST['username'] ?? ''),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'senha' => $_POST['password'] ?? '',
            'birth' => $_POST['birth'] ?? '',
            'gender' => $_POST['gender'] ?? ''
        ];
        $conf = $_POST['confirm'] ?? '';

        if (empty($data['nome']) || empty($data['username']) || empty($data['email'])) return "Preencha tudo.";
        if (!preg_match("/^[a-zA-ZÀ-ÿ\s]+$/", $data['nome'])) return "Nome inválido (apenas letras).";
        if (!preg_match("/^[a-zA-Z0-9_]+$/", $data['username'])) return "Usuário inválido (sem espaços).";
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) return "Email inválido.";
        if (!Security::checkPassword($data['senha'])) return "Senha fraca (Min 6, Maiúscula, Número).";
        if ($data['senha'] !== $conf) return "Senhas não conferem.";
        
        $ageCheck = Security::checkAge($data['birth']);
        if ($ageCheck !== true) return $ageCheck;

        if ($this->model->register($data)) {
            header("Location: index.php?created=1");
            exit;
        }
        return "Email ou Usuário em uso.";
    }

    public function update() {
        $uid = $_SESSION['jb_session']['id'];
        
        $name = Security::clean($_POST['name']);
        $user = Security::clean($_POST['username']);
        $gen = $_POST['gender'];

        if (empty($name) || empty($user)) {
            return "Nome e Usuário são obrigatórios.";
        }

        if (!preg_match("/^[a-zA-ZÀ-ÿ\s]+$/", $name)) {
            return "Nome inválido: use apenas letras e espaços.";
        }

        if (!preg_match("/^[a-zA-Z0-9_]+$/", $user)) {
            return "Usuário inválido: sem espaços ou caracteres especiais.";
        }

        if ($this->model->verificarDuplicidade($user, $uid)) {
            return "Este nome de usuário já está em uso. Tente outro.";
        }

        $photoPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            if ($_FILES['photo']['size'] > 2 * 1024 * 1024) return "Arquivo > 2MB.";
            
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $fileName = "jb_" . $uid . "_" . time() . "." . $ext;
            
            if (!is_dir("assets/uploads")) mkdir("assets/uploads", 0777, true);
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], "assets/uploads/" . $fileName)) {
                $this->model->logImage($uid, $fileName);
                $photoPath = $fileName; 
            }
        }

        $this->model->updateUser($uid, $name, $user, $gen);
        
        $_SESSION['jb_session']['nome'] = $name;
        $_SESSION['jb_session']['username'] = $user;
        
        return "Perfil atualizado com sucesso!";
    }
}
?>