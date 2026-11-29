<?php

// admin/usuarios.php
require_once 'verificar.php';           // garante que está logado (e já inicia a sessão)
require_once '../config/conexao.php';
require_once '../funcoes/banco-usuarios.php';

// só o administrador (id 1) pode acessar esta página
if ((int)$_SESSION['id_usuario'] !== 1) {
    header('Location: index.php');
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $tipo_perfil = trim($_POST['tipo_perfil']);

    if (!empty($nome) && !empty($email) && !empty($senha) && !empty($tipo_perfil)) {
        try {
            inserirUsuario($conexao, $nome, $email, $senha, $tipo_perfil);
            $sucesso = "Usuário cadastrado com sucesso!";
        } catch (PDOException $e) {
            $erro = "Erro ao cadastrar: Este e-mail já pode estar em uso.";
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}

if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    // Evita que o admin exclua a própria conta ativa no momento
    if ($id !== (int) $_SESSION['id_usuario']) {
        excluirUsuario($conexao, $id);
        header('Location: usuarios.php');
        exit;
    } else {
        $erro = "Não pode excluir a sua própria conta ativa.";
    }
}

$usuarios = listarUsuarios($conexao);


?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Gestão de usuários - PetLife</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
 <header>
    <div class="header-wrapper">
        <h2>🐾 PetLife - Painel de Gestão</h2>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="tutores.php">Tutores</a></li>
                <li><a href="pets.php">Pets</a></li>
                <li><a href="veterinarios.php">Veterinários</a></li>
                <li><a href="consultas.php">Consultas</a></li>
                <li><a href="usuarios.php">Usuários</a></li>
                <li><a href="logout.php">Sair</a></li>
            </ul>
        </nav>
    </div>
</header>

    <div class="container">
        <h1>Gestão de Utilizadores do Sistema</h1>

        <?php if ($erro): ?>
            <div style="background-color: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px;"><?= $erro ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div style="background-color: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px;"><?= $sucesso ?></div>
        <?php endif; ?>

        <form action="usuarios.php" method="POST">
            <input type="text" name="nome" placeholder="Nome do Utilizador" required>
            <input type="email" name="email" placeholder="E-mail de Acesso" required>
            <input type="password" name="senha" placeholder="Senha de Acesso" required>
            <button type="submit">Cadastrar Novo Utilizador</button>
        </form>

        <hr>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th colspan="2">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id_usuario'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <?php if ($u['id_usuario'] != $_SESSION['id_usuario']): ?>
                                <a href="usuarios.php?excluir=<?= $u['id_usuario'] ?>" onclick="return confirm('Tem certeza que deseja excluir este utilizador?')" style="color: #c62828; text-decoration: none; font-weight: 600;">Excluir</a>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 13px;">(A sua conta)</span>
                            <?php endif; ?>
                                <td><button class="btn-editar"
                                data-id="2"
                                data-id_usuario="<?=htmlspecialchars($u['id_usuario'])?>"
                                data-email="<?= htmlspecialchars($u['email']) ?>"
                                data-senha="<?= htmlspecialchars($u['senha']) ?>"
                                data-tipo_perfil="<?= htmlspecialchars($u['tipo_perfil']) ?>"
                                data-nome="<?= htmlspecialchars($u['nome']) ?>">
                                >Editar</button></td>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- Modal de edição -->
    <div id="modalEditar" class="modal">

        <div class="modal-conteudo">

            <span id="fecharModal" class="fechar">&times;</span>

            <h2>Editar Tutor</h2>

            <form id="formEditar">

                <input type="hidden" id="edit-id_usuario">

                <label>EMAIL</label>
                <input type="text" id="edit-email" required>

                <label>SENHA</label>
                <input type="text" id="edit-senha" required>

                <label>TIPO DO PERFIL</label>
                <input type="text" id="edit-tipo_perfil" required>

                <label>NOME</label>
                <input type="text" id="edit-nome" required>

            

                <div class="botoes-modal">

                    <button type="button" id="cancelar">
                        Cancelar
                    </button>

                    <button type="submit" id="salvar">
                        Salvar alterações
                    </button>
                    

                </div>

            </form>

        </div>

    </div>
<script>
 

        const modal = document.getElementById('modalEditar');

        const botoesEditar = document.querySelectorAll('.btn-editar');

        const fecharModal = document.getElementById('fecharModal');

        const cancelar = document.getElementById('cancelar');

        const form = document.getElementById('formEditar');


        // Abrir modal e preencher os dados
        botoesEditar.forEach(botao => {

            botao.addEventListener('click', function() {

                document.getElementById('edit-id_usuario').value = this.dataset.id_usuario;

                document.getElementById('edit-email').value = this.dataset.email;

                document.getElementById('edit-senha').value = this.dataset.senha;

                document.getElementById('edit-tipo_perfil').value = this.dataset.tipo_perfil;

                document.getElementById('edit-nome').value = this.dataset.nome;


                modal.style.display = 'flex';

            });

        });


        // Fechar modal
        function fechar() {
            modal.style.display = 'none';
        }

        fecharModal.addEventListener('click', fechar);

        cancelar.addEventListener('click', fechar);


        // Fechar clicando fora
        modal.addEventListener('click', function(event) {

            if (event.target === modal) {
                fechar();
            }

        });




 </script>
</body>
</html>