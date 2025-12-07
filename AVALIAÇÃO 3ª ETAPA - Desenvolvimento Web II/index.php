<?php
require_once 'controles/acesso.php';
$alert = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ctrl = new AccessController();
    $alert = $ctrl->login();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>JBChat - Login</title>
    <link rel="stylesheet" href="assets/css/jb-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="split-screen">
        <div class="split-left">
            <div class="brand-big">JBChat</div>
            <p class="brand-desc">A rede social para quem desenvolve o futuro.</p>
        </div>

        <div class="split-right">
            <div class="auth-container">
                <h2 class="auth-title">Login</h2>
                
                <?php if($alert): ?><div class="msg error"><?= $alert ?></div><?php endif; ?>
                <?php if(isset($_GET['created'])): ?><div class="msg success">Conta criada com sucesso.</div><?php endif; ?>

                <form method="post">
                    <div class="field">
                        <label>Seu Email</label>
                        <input type="email" name="email" placeholder="exemplo@email.com" required>
                    </div>
                    <div class="field">
                        <label>Sua Senha</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="btn-orange">Acessar Painel</button>
                </form>
                
                <a href="signup.php" class="link-center">Ainda não tem conta? Cadastre-se</a>
            </div>
        </div>
    </div>
</body>
</html>