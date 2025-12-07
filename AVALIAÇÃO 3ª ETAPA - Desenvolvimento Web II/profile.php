<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
session_start();
if (!isset($_SESSION['jb_session'])) { header("Location: index.php"); exit; }

require_once 'controles/acesso.php';
require_once 'modelos/usuario.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ctrl = new AccessController();
    $msg = $ctrl->update();
}

$model = new UserModel();
$me = $model->getUserById($_SESSION['jb_session']['id']);
$pic = $me['current_pic'] ? "assets/uploads/".$me['current_pic'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil - JBChat</title>
    <link rel="stylesheet" href="assets/css/jb-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-logo">JBChat</div>
            <a href="home.php" class="menu-link">🏠 <span>Feed</span></a>
            <a href="explore.php" class="menu-link">🔍 <span>Explorar</span></a>
            <a href="profile.php" class="menu-link active">👤 <span>Perfil</span></a>
            <a href="logout.php" class="menu-link menu-logout">🚪 <span>Sair</span></a>
        </aside>

        <main class="main-content">
            <div class="profile-container">
                
                <div class="profile-hero">
                    <div class="profile-cover"></div>
                    <div class="profile-stats-card">
                        <div class="profile-avatar-container">
                            <img src="<?= $pic ?>" class="profile-avatar-big">
                            </div>
                        <div class="profile-texts">
                            <h1><?= htmlspecialchars($me['nome']) ?></h1>
                            <p>@<?= htmlspecialchars($me['username']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:25px; color:var(--orange); border-bottom:1px solid var(--light-slate); padding-bottom:15px;">Editar Informações</h3>
                    
                    <?php if($msg): ?><div class="msg success"><?= $msg ?></div><?php endif; ?>

                    <form method="post" enctype="multipart/form-data" class="grid-2">
                        <div class="field span-2">
                            <label>Alterar Foto de Perfil</label>
                            <input type="file" name="photo" accept="image/*" style="background:var(--midnight); padding:10px;">
                        </div>
                        
                        <div class="field">
                            <label>Nome Completo</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($me['nome']) ?>" required>
                        </div>
                        
                        <div class="field">
                            <label>Nome de Usuário</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($me['username']) ?>" required>
                        </div>
                        
                        <div class="field">
                            <label>Gênero</label>
                            <select name="gender">
                                <option value="masculino" <?= $me['genero']=='masculino'?'selected':'' ?>>Masculino</option>
                                <option value="feminino" <?= $me['genero']=='feminino'?'selected':'' ?>>Feminino</option>
                                <option value="outro" <?= $me['genero']=='outro'?'selected':'' ?>>Outro</option>
                            </select>
                        </div>

                        <div class="span-2" style="margin-top:15px;">
                            <button type="submit" class="btn-orange" style="width:100%">Salvar Alterações</button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
</body>
</html>