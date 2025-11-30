<?php
if ($_POST) {
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);
    
    if (!empty($name) && !empty($password)) {
        $passwordHash = hash('sha256', $password);
        
        try {
            $sql = $pdo->prepare("SELECT * FROM account_login WHERE name = ? AND password = ?");
            $sql->execute([$name, $passwordHash]);
            $user = $sql->fetch();
            
            if ($user) {
                if ($user['ban'] == 1) {
                    $error = "Usuário banido! Motivo: " . ($user['motivo_ban'] ?? 'Não especificado');
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['a_level'] = $user['a_level'];
                    $_SESSION['user_credits'] = $user['credits'];
                    redirect('index.php?page=dashboard');
                }
            } else {
                $error = "Usuário ou senha inválidos!";
            }
        } catch(PDOException $e) {
            $error = "Erro no sistema. Tente novamente.";
        }
    } else {
        $error = "Preencha todos os campos!";
    }
}
?>

<div class="login-container">
    <h2>🔐 Login do Sistema</h2>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form method="post">
        <input type="text" name="name" placeholder="👤 Usuário" required 
               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        <input type="password" name="password" placeholder="🔒 Senha" required>
        <button type="submit">🚀 Entrar</button>
    </form>
    
    <div style="margin-top: 25px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
        <h4 style="margin-bottom: 10px; color: #666;">👥 Contas para Teste:</h4>
        <div style="font-size: 12px; color: #888;">
            <strong>Admin:</strong> Horusmod / 0987<br>
            <strong>Usuário:</strong> Shiva / 0987
        </div>
    </div>
</div>