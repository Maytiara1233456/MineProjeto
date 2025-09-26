<?php

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="CSS/base.css">
    <title>Usuários</title>
</head>

<body>
    <header>
        <?php require_once "_parts/_menu.php" ?>
    </header>

    <main class="container mt-3">
        <div class="mt-3 mb-3">
            <a href="GerUsuarios.php" class="btn btn-outline-success">
                <i class="bi bi-plus-circle"></i> Novo Usuário
            </a>
        </div>

        <table class="table table-striped table-primary table-hover">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">#</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Foto</th>
                </tr>
            </thead>

            <?php
            spl_autoload_register(function ($class) {
                require_once "classes/{$class}.class.php";
            });

            $usuario = new Usuarios();
            $usuarios = $usuario->listarTodos(); // Certifique-se que esse método existe na classe Usuarios
            ?>

            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td class="text-center"><?php echo $u->id_usuario; ?></td>
                        <td><?php echo $u->nome; ?></td>
                        <td><?php echo $u->email; ?></td>
                        <td>
                            <?php if (!empty($u->foto)): ?>
                                <img src="<?php echo $u->foto; ?>" width="60" height="60" style="object-fit: cover; border-radius: 5px;" alt="Foto de <?php echo $u->nome; ?>">
                            <?php else: ?>
                                <span class="text-muted">Sem foto</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <?php require_once "_parts/_footer.php" ?>
    </footer>
</body>

</html>
