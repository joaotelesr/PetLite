<?php
// funcoes/banco-usuarios.php

function listarUsuarios($conexao) {
    // a senha NÃO é buscada: ela nunca deve ir para a tela
    $sql = "SELECT id_usuario, nome, email, tipo_perfil FROM USUARIO ORDER BY nome ASC";
    $stmt = $conexao->query($sql);
    return $stmt->fetchAll();
}

function inserirUsuario($conexao, $nome, $email, $senha, $tipo_perfil = null) {
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO USUARIO (nome, email, senha, tipo_perfil) VALUES (:nome, :email, :senha, :tipo_perfil)";
    $stmt = $conexao->prepare($sql);
    return $stmt->execute([
        ':nome'        => $nome,
        ':email'       => $email,
        ':senha'       => $senhaHash,
        ':tipo_perfil' => $tipo_perfil
    ]);
}

function excluirUsuario($conexao, $id_usuario) {
    $sql = "DELETE FROM USUARIO WHERE id_usuario = :id_usuario";
    $stmt = $conexao->prepare($sql);
    return $stmt->execute([':id_usuario' => $id_usuario]);
}
?>
