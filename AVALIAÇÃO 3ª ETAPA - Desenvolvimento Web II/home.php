<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
session_start();
if (!isset($_SESSION['jb_session'])) { header("Location: index.php"); exit; }

require_once 'controles/controlefeed.php';
require_once 'modelos/usuario.php';

$app = new PlatformController();
$userModel = new UserModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['body'])) $app->post();
    if (isset($_POST['pid'])) $app->like();
}

$me = $userModel->getUserById($_SESSION['jb_session']['id']);
$avatar = $me['current_pic'] ? "assets/uploads/".$me['current_pic'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
$posts = $app->getStream();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feed - JBChat</title>
    <link rel="stylesheet" href="assets/css/jb-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script>window.onpageshow = function(e){ if(e.persisted) window.location.reload(); }</script>
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-logo">JBChat</div>
            <a href="home.php" class="menu-link active">🏠 <span>Feed</span></a>
            <a href="explore.php" class="menu-link">🔍 <span>Explorar</span></a>
            <a href="profile.php" class="menu-link">👤 <span>Perfil</span></a>
            <a href="logout.php" class="menu-link menu-logout">🚪 <span>Sair</span></a>
        </aside>

        <main class="main-content">
            <div class="feed-container">
                
                <div class="card create-post-card">
                    <div class="cp-header">
                        <img src="<?= $avatar ?>" class="avatar">
                        <div class="cp-user">
                            <h3><?= htmlspecialchars($me['nome']) ?></h3>
                            <span>@<?= htmlspecialchars($me['username']) ?></span>
                        </div>
                    </div>
                    <form method="post">
                        <textarea name="body" class="cp-input" placeholder="No que você está pensando hoje?" required></textarea>
                        <div class="cp-actions">
                            <button type="submit" class="btn-orange">Publicar</button>
                        </div>
                    </form>
                </div>

                <div class="feed-list">
                    <?php if(empty($posts)): ?>
                        <div style="text-align:center; color:#94a3b8; margin-top:40px;">
                            <p>Seu feed está vazio. Siga pessoas na aba Explorar!</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach($posts as $p): 
                        $pic = $p['author_pic'] ? "assets/uploads/".$p['author_pic'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
                        $liked = $app->checkLiked($p['id']);
                    ?>
                    <div class="card post-card">
                        <div class="post-header">
                            <img src="<?= $pic ?>" class="avatar">
                            <div class="post-info">
                                <h4><?= htmlspecialchars($p['nome']) ?></h4>
                                <span>@<?= htmlspecialchars($p['username']) ?> • <?= date('d/m H:i', strtotime($p['data_criacao'])) ?></span>
                            </div>
                        </div>
                        
                        <div class="post-body">
                            <?= nl2br(htmlspecialchars($p['conteudo'])) ?>
                        </div>
                        
                        <form method="post" class="post-foot">
                            <button type="submit" name="pid" value="<?= $p['id'] ?>" class="btn-like <?= $liked ? 'active' : '' ?>">
                                <span class="icon-thumb">👍</span> 
                                
                                <span class="like-count"><?= $p['curtidas'] ?></span>
                                
                                <span class="like-text"><?= $liked ? 'Curtido' : 'Curtir' ?></span>
                            </button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </main>
    </div>
</body>
</html>