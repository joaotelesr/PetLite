<?php
// admin/criar-admin.php
// Cria o primeiro administrador. Só funciona enquanto NÃO houver nenhum usuário cadastrado,
// então não apaga nada e não pode ser usado para "resetar" o sistema.
require_once '../config/conexao.php';

try {
    // Cria a tabela apenas se ela ainda não existir (mesma estrutura usada no banco)
    $conexao->exec("CREATE TABLE IF NOT EXISTS USUARIO (
        id_usuario INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT NOT NULL UNIQUE,
        senha TEXT NOT NULL,
        tipo_perfil TEXT,
        nome TEXT
    )");

    $total = (int) $conexao->query("SELECT COUNT(*) FROM USUARIO")->fetchColumn();

    echo "<div style='font-family: Arial; padding: 30px; text-align: center;'>";

    if ($total > 0) {
        echo "<h2 style='color: #c62828;'>Já existem usuários cadastrados.</h2>";
        echo "<p>Por segurança, esta página só cria o administrador quando o sistema está vazio.</p><br>";
    } else {
        $insert = $conexao->prepare("INSERT INTO USUARIO (nome, email, senha, tipo_perfil)
                                     VALUES (:nome, :email, :senha, :perfil)");
        $insert->execute([
            ':nome'   => 'Administrador',
            ':email'  => 'admin@petlife.com',
            ':senha'  => password_hash('123456', PASSWORD_DEFAULT),
            ':perfil' => 'admin'
        ]);

        echo "<h2 style='color: #2e7d32;'>Administrador cadastrado.</h2>";
        echo "<p><strong>E-mail:</strong> admin@petlife.com</p>";
        echo "<p><strong>Senha:</strong> 123456 (troque assim que entrar)</p><br>";
    }

    echo "<a href='login.php' style='padding: 12px 25px; background: #ff7a00; color: white; text-decoration: none; border-radius: 6px; font-weight: bold;'>Ir para a Tela de Login</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "Erro ao criar o administrador: " . $e->getMessage();
}
