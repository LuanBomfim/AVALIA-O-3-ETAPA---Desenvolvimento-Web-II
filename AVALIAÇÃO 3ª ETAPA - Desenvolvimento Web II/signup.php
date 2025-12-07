<?php
require_once 'controles/acesso.php';
$alert = "";
$old = ['name'=>'','username'=>'','email'=>'','birth'=>'','gender'=>'', 'password'=>'','', 'confirm'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $ctrl = new AccessController();
    $alert = $ctrl->signup();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>JBChat - Cadastro</title>
    <link rel="stylesheet" href="assets/css/jb-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="split-screen">
        <div class="split-left">
            <div class="brand-big">JBChat</div>
            <p class="brand-desc">Junte-se à nossa comunidade tech.</p>
        </div>

        <div class="split-right">
            <div class="auth-container" style="max-width: 600px;">
                <h2 class="auth-title">Criar Conta</h2>
                <?php if($alert): ?><div class="msg error"><?= $alert ?></div><?php endif; ?>

                <form method="post" class="grid-2">
                    <div class="field span-2">
                        <label>Nome Completo</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($old['name']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Usuário</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($old['username']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Senha</label>
                        <input type="password" name="password" placeholder="Min 6, Maiúscula, Num" value="<?= htmlspecialchars($old['password']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Confirmar Senha</label>
                        <input type="password" name="confirm" value="<?= htmlspecialchars($old['confirm']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Nascimento</label>
                        <input type="date" name="birth" value="<?= $old['birth'] ?>" required>
                    </div>
                    <div class="field">
                        <label>Gênero</label>
                        <select name="gender" required>
                            <option value="masculino" <?= $old['gender']=='masculino'?'selected':'' ?>>Masculino</option>
                            <option value="feminino" <?= $old['gender']=='feminino'?'selected':'' ?>>Feminino</option>
                            <option value="outro" <?= $old['gender']=='outro'?'selected':'' ?>>Outro</option>
                        </select>
                    </div>
                    <div class="span-2">
                        <button type="submit" class="btn-orange">Confirmar Registro</button>
                    </div>
                </form>
                <a href="index.php" class="link-center">Já possui conta? Entrar</a>
            </div>
        </div>
    </div>
</body>
</html>