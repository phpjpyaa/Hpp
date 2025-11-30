<?php
$user_id = $_SESSION['user_id'];

try {
    // Carregar dados do usuário
    $sql_user = $pdo->prepare("SELECT * FROM account_login WHERE id = ?");
    $sql_user->execute([$user_id]);
    $user = $sql_user->fetch();
    
    // Carregar tokens do usuário
    $tokens = $pdo->prepare("SELECT * FROM tokens WHERE Username = ? ORDER BY EndDate DESC");
    $tokens->execute([$user['name']]);
    $user_tokens = $tokens->fetchAll();
    
    // Carregar produtos
    $products = $pdo->query("SELECT * FROM products WHERE status = 'ON' ORDER BY id DESC")->fetchAll();
    
} catch(PDOException $e) {
    $error = "Erro ao carregar dados do sistema.";
}
?>

<div class="header">
    <h1>🎯 Dashboard - Bem-vindo, <?php echo htmlspecialchars($user['name']); ?></h1>
    <div class="user-info">
        <span>💰 <?php echo number_format($user['credits']); ?> créditos</span>
        <span>👑 Nível: <?php echo $user['a_level']; ?></span>
        <a href="index.php?logout=true">🚪 Sair</a>
    </div>
</div>

<div class="container">
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="section">
        <h2>🔑 Meus Tokens</h2>
        <?php if(empty($user_tokens)): ?>
            <div class="alert alert-info">📝 Nenhum token encontrado.</div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>👤 Usuário</th>
                            <th>📅 Data Início</th>
                            <th>📅 Data Fim</th>
                            <th>⏳ Dias Restantes</th>
                            <th>📊 Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($user_tokens as $token): 
                            $endDate = new DateTime($token['EndDate']);
                            $now = new DateTime();
                            $interval = $now->diff($endDate);
                            $daysLeft = $interval->format('%r%a');
                            $isExpired = $daysLeft < 0;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($token['Username']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($token['StartDate'])); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($token['EndDate'])); ?></td>
                            <td>
                                <?php if($isExpired): ?>
                                    <span style="color: #e74c3c;">Expirado</span>
                                <?php else: ?>
                                    <strong><?php echo $daysLeft; ?> dias</strong>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($token['ban'] == 1): ?>
                                    <span class="status-badge status-banned">🚫 Banido</span>
                                <?php elseif($token['pause'] == 1): ?>
                                    <span class="status-badge status-paused">⏸️ Pausado</span>
                                <?php else: ?>
                                    <span class="status-badge status-active">✅ Ativo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h2>🎮 Produtos Disponíveis</h2>
        <div class="products-grid">
            <?php foreach($products as $product): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($product['img']); ?>" 
                     alt="<?php echo htmlspecialchars($product['gamename']); ?>"
                     onerror="this.src='https://via.placeholder.com/120x120/667eea/ffffff?text=MOD'">
                <h3><?php echo htmlspecialchars($product['gamename']); ?></h3>
                <p>📱 Versão: <?php echo htmlspecialchars($product['version']); ?></p>
                <p>⚡ Modo: <?php echo htmlspecialchars($product['mode']); ?></p>
                <p>🔄 Atualizado: <?php echo date('d/m/Y', strtotime($product['last_update'])); ?></p>
                <p>💾 Tamanho: <?php echo $product['apk_size']; ?> MB</p>
                <a href="<?php echo htmlspecialchars($product['download']); ?>" class="btn" target="_blank">
                    📥 Download
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if(isAdmin()): ?>
    <div class="section" style="text-align: center;">
        <a href="index.php?page=admin" class="btn-admin">👑 Painel Administrativo</a>
    </div>
    <?php endif; ?>
</div>