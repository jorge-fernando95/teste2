<?php
require_once 'conexao.php';
session_start();

/**
 * Registrar usuário
 * Salva nome, email, senha, telefone com DDI e país
 */
function registro($nome, $email, $senha, $telefone, $conn) {
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $telefoneLimpo = str_replace(' ', '', $telefone);

    $stmt = $conn->prepare("
        INSERT INTO usuarios (nome, email, senha, telefone, data_cadastro)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("ssss", $nome, $email, $senhaHash, $telefoneLimpo);
    return $stmt->execute();
}




 // Login apenas com telefone

 

function loginTelefone($senha, $telefone, $conn) {
    // garante sessão
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // normaliza telefone: remove tudo que não é dígito
    $telefoneLimpo = preg_replace('/\D+/', '', $telefone);

    // busca pelo telefone (que deve estar armazenado apenas com dígitos)
    if ($stmt = $conn->prepare("SELECT id, nome, foto, senha FROM usuarios WHERE telefone = ?")) {
        $stmt->bind_param("s", $telefoneLimpo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $usuario = $result->fetch_assoc();

            // verifica a senha com password_verify (assumindo que o DB guarda password_hash)
            if (isset($usuario['senha']) && password_verify($senha, $usuario['senha'])) {
                
                // setar a sessão do usuário
                $_SESSION['usuario_id']   = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_foto'] = $usuario['foto'] ?? null;

                $stmt->close();
                return true;
            }
        }
        $stmt->close();
    }

    return false;
}
?>
