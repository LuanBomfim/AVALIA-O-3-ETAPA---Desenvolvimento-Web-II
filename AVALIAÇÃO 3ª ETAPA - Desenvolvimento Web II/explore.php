<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
session_start();
if (!isset($_SESSION['jb_session'])) { header("Location: index.php"); exit; }

require_once 'modelos/usuario.php';
$model = new UserModel();
$meId = $_SESSION['jb_session']['id'];

if (isset($_POST['target'])) $model->toggleFollow($meId, $_POST['target']);

$q = $_GET['q'] ?? '';
$results = $q ? $model->searchUsers($q, $meId) : [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Explorar - JBChat</title>
    <link rel="stylesheet" href="assets/css/jb-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script>window.onpageshow = function(e){ if(e.persisted) window.location.reload(); }</script>
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-logo">JBChat</div>
            <a href="home.php" class="menu-link">🏠 <span>Feed</span></a>
            <a href="explore.php" class="menu-link active">🔍 <span>Explorar</span></a>
            <a href="profile.php" class="menu-link">👤 <span>Perfil</span></a>
            <a href="logout.php" class="menu-link menu-logout">🚪 <span>Sair</span></a>
        </aside>

        <main class="main-content">
            <div class="search-container">
                
                <form method="get" class="search-header">
                    <input type="text" name="q" class="search-input" placeholder="Busque por nome ou @usuario..." value="<?= htmlspecialchars($q) ?>">
                    <button type="submit" class="search-btn">🔍</button>
                </form>

                <div class="results-grid">
                    <?php if($q && empty($results)): ?>
                        <div style="text-align:center; padding:40px; color:var(--gray); grid-column:1/-1;">
                            Nenhum usuário encontrado para "<strong><?= htmlspecialchars($q) ?></strong>".
                        </div>
                    <?php endif; ?>
                    
                    <?php foreach($results as $r): 
                        $pic = $r['current_pic'] ? "assets/uploads/".$r['current_pic'] : "https://cdn-icons-png.flaticon.com/512/847/847969.png";
                        $follow = $model->isFollowing($meId, $r['id']);
                    ?>
                    
                    <div class="search-card">
                        <img src="<?= $pic ?>" class="search-avatar">
                        
                        <div class="search-info">
                            <h4><?= htmlspecialchars($r['nome']) ?></h4>
                            <p>@<?= htmlspecialchars($r['username']) ?></p>
                        </div>

                        <div class="search-actions">
                            <form method="post">
                                <input type="hidden" name="target" value="<?= $r['id'] ?>">
                                <button type="submit" class="btn-follow <?= $follow ? 'following' : '' ?>">
                                    <?= $follow ? 'Seguindo' : 'Seguir' ?>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </main>
    </div>
</body>
</html>