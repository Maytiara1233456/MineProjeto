<?php
spl_autoload_register(function($class){
  require_once "classes/{$class}.class.php";
});

$usuario = new Usuarios();

if (filter_has_var(INPUT_POST, 'btnGravar')):
    $usuario->setNome(filter_input(INPUT_POST, 'nome'));
    $usuario->setEmail(filter_input(INPUT_POST, 'email'));
    $usuario->setSenha(password_hash(filter_input(INPUT_POST, 'senha'), PASSWORD_DEFAULT));

    // Upload de foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        if (!$usuario->uploadFoto($_FILES['foto'])) {
            echo "<script>alert('Erro ao fazer upload da foto.'); window.history.back();</script>";
            exit;
        }
    }

    $resultado = $usuario->add();
    if ($resultado === true):
        echo "<script>alert('Usuário cadastrado com sucesso.'); window.location.href='usuarios.php';</script>";
    else:
        echo "<script>alert('{$resultado}'); window.history.back();</script>";
    endif;

elseif (filter_has_var(INPUT_POST, 'btnLogar')):
    $usuario->setNome(filter_input(INPUT_POST, 'nome'));
    $usuario->setSenha(filter_input(INPUT_POST, 'senha'));

    $mensagem = $usuario->login();
    echo "<script>alert('{$mensagem}'); window.history.back();</script>";

elseif (filter_has_var(INPUT_POST, 'btnAltSenha')):
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $usuario->setNome($_SESSION['user_name']);
    $senha = filter_input(INPUT_POST, 'senha');
    $confirma = filter_input(INPUT_POST, 'confirma');

    if ($senha !== $confirma):
        echo "<script>alert('Senha e confirmação diferentes.'); window.history.back();</script>";
        exit;
    endif;

    $usuario->setSenha($senha);
    $senhaAtual = filter_input(INPUT_POST, 'senhaAtual');

    if ($usuario->alterarSenha($senhaAtual)):
        echo "<script>alert('Senha alterada com sucesso.'); window.location.href='dashboard.php';</script>";
    else:
        echo "<script>alert('Erro ao alterar senha.'); window.history.back();</script>";
    endif;

elseif (filter_has_var(INPUT_POST, 'btnAltEmail')):
    $usuario->setNome(filter_input(INPUT_POST, 'nome'));
    $usuario->setSenha(filter_input(INPUT_POST, 'senha'));
    $usuario->setEmail(filter_input(INPUT_POST, 'email'));

    $resultado = $usuario->atualiza_email();

    if ($resultado === true):
        echo "<script>alert('E-mail alterado com sucesso.'); window.location.href='dashboard.php';</script>";
    else:
        echo "<script>alert('{$resultado}'); window.history.back();</script>";
    endif;

else:
    echo "<script>alert('Ação inválida.'); window.history.back();</script>";
endif;
