<?php
// Ações administrativas
if ($_POST) {
    if (isset($_POST['add_credits'])) {
        $user_id = intval($_POST['user_id']);
        $credits = intval($_POST['credits']);
        
        if ($credits > 0) {
            try {
                $sql = $pdo->prepare("UPDATE account_login SET credits = credits + ? WHERE id = ?");
                $sql->execute([$credits, $user_id]);
                
                // Log da ação
                $user_sql = $pdo->prepare("SELECT name FROM account_login WHERE id = ?");
                $user_sql->execute([$user_id]);
                $target_user = $user_sql->fetch();
                
                $log_sql = $pdo->prepare("INSERT INTO logs_admin (action, username, cliente, data, info_adicional) VALUES (?, ?, ?, NOW(), ?)");
                $log_sql->execute([
                    'Creditos adicionados', 
                    $_SESSION['user_name'], 
                    $target_user['name'], 
                    "Quantidade: $credits"
                ]);
                
                $success = "✅ Créditos adicionados com sucesso para " . $target_user['name'] . "!";
            } catch(PDOException $e) {
                $error = "❌ Erro ao adicionar créditos: " . $e->getMessage();
            }
        } else {
            $error = "❌ Valor de créditos deve ser maior que zero!";
        }
    }
    
    // Adicione mais ações administrativas aqui (banir, desbanir, etc.)
}

try {
    $users = $pdo->query("SELECT * FROM account_login ORDER BY id")->fetchAll();
    $logs = $pdo->query("SELECT * FROM logs_admin ORDER BY id DESC LIMIT 50")->fetchAll();
    $all_tokens = $pdo->query("SELECT * FROM tokens ORDER BY id DESC")->fetchAll();
} catch(PDOException $e) {
    $error = "❌ Erro ao carregar dados do sistema.";
}
?>

<div class="header">
    <h1>👑 Painel Administrativo</h1>
    <div class="user-info">
        <a href="index.php?page=dashboard">📊 Voltar ao Dashboard</a>
        <a href="index.php?logout=true">🚪 Sair</a>
    </div>
</div>

<div class="container">
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="section">
        <h2>👥 Gerenciar Usuários</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>👤 Nome</th>
                        <th>📧 Email</th>
                        <th>💰 Créditos</th>
                        <th>👑 Nível</th>
                        <th>📊 Status</th>
                        <th>⚡ Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                            <?php if($user['a_level'] >= 99): ?>
                                <br><small style="color: #e74c3c;">👑 Administrador</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><strong><?php echo number_format($user['credits']); ?></strong></td>
                        <td><?php echo $user['a_level']; ?></td>
                        <td>
                            <?php if($user['ban'] == 1): ?>
                                <span class="status-badge status-banned">🚫 Banido</span>
                            <?php else: ?>
                                <span class="status-badge status-active">✅ Ativo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" class="form-inline">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <input type="number" name="credits" placeholder="Créditos" min="1" max="1000000" required style="width: 120px;">
                                <button type="submit" name="add_credits">💰 Adicionar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="section">
        <h2>🔑 Todos os Tokens</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>👤 Usuário</th>
                        <th>📅 Início</th>
                        <th>📅 Fim</th>
                        <th>👨‍💼 Vendedor</th>
                        <th>📊 Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($all_tokens as $token): ?>
                    <tr>
                        <td><?php echo $token['id']; ?></td>
                        <td><?php echo htmlspecialchars($token['Username']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($token['StartDate'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($token['EndDate'])); ?></td>
                        <td><?php echo htmlspecialchars($token['Vendedor']); ?></td>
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
    </div>

    <div class="section">
        <h2>📋 Logs do Sistema</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>⚡ Ação</th>
                        <th>👤 Usuário</th>
                        <th>🎯 Cliente</th>
                        <th>📅 Data</th>
                        <th>ℹ️ Info</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr>
                        <td><?php echo $log['id']; ?></td>
                        <td><?php echo htmlspecialchars($log['action']); ?></td>
                        <td><?php echo htmlspecialchars($log['username']); ?></td>
                        <td><?php echo htmlspecialchars($log['cliente']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($log['data'])); ?></td>
                        <td><?php echo htmlspecialchars($log['info_adicional']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>