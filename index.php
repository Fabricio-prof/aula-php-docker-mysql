<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

$mensagem = '';
$tipo_mensagem = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validação básica
    if (empty($nome) || empty($email)) {
        $mensagem = 'Por favor, preencha todos os campos!';
        $tipo_mensagem = 'erro';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = 'Email inválido!';
        $tipo_mensagem = 'erro';
    } else {
        // Preparar e executar insert
        $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");

        if (!$stmt) {
            $mensagem = 'Erro ao preparar statement: ' . $conexao->error;
            $tipo_mensagem = 'erro';
        } else {
            $stmt->bind_param("ss", $nome, $email);

            if ($stmt->execute()) {
                $mensagem = 'Usuário cadastrado com sucesso!';
                $tipo_mensagem = 'sucesso';
                // Limpar formulário
                $nome = '';
                $email = '';
            } else {
                // Verificar se é erro de email duplicado
                if ($conexao->errno == 1062) {
                    $mensagem = 'Este email já está cadastrado!';
                } else {
                    $mensagem = 'Erro ao cadastrar usuário: ' . $stmt->error;
                }
                $tipo_mensagem = 'erro';
            }

            $stmt->close();
        }
    }
}

// Buscar usuários cadastrados
$usuarios = [];
$resultado = $conexao->query("SELECT id, nome, email, DATE_FORMAT(data_criacao, '%d/%m/%Y %H:%i') as data_criacao FROM usuarios ORDER BY id DESC");

if ($resultado) {
    while ($linha = $resultado->fetch_assoc()) {
        $usuarios[] = $linha;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        header h1 {
            font-size: 2em;
            margin-bottom: 5px;
        }

        header p {
            opacity: 0.9;
            font-size: 0.95em;
        }

        .content {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 40px;
        }

        .form-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.95em;
        }

        input[type="text"],
        input[type="email"] {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .button-group {
            grid-column: 1 / -1;
            display: flex;
            gap: 10px;
        }

        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        button[type="reset"] {
            background: #f0f0f0;
            color: #333;
        }

        button[type="reset"]:hover {
            background: #e0e0e0;
        }

        .mensagem {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mensagem.sucesso {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .mensagem.erro {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #f5222d;
        }

        .usuarios-section {
            margin-top: 40px;
        }

        .usuarios-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 15px;
            text-align: left;
            color: #333;
            font-weight: 600;
            border-bottom: 2px solid #667eea;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #555;
        }

        tbody tr:hover {
            background: #f8f9fa;
            transition: background 0.2s ease;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .sem-usuarios {
            text-align: center;
            color: #999;
            padding: 30px;
            font-style: italic;
        }

        .id {
            font-weight: 600;
            color: #667eea;
        }

        .email {
            word-break: break-all;
        }

        @media (max-width: 768px) {
            form {
                grid-template-columns: 1fr;
            }

            .button-group {
                grid-column: 1;
            }

            table {
                font-size: 0.9em;
            }

            th,
            td {
                padding: 10px;
            }

            header h1 {
                font-size: 1.5em;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>📋 Cadastro de Usuários</h1>
            <p>Aplicação PHP com MySQL e Docker Compose</p>
        </header>

        <div class="content">
            <?php if (!empty($mensagem)): ?>
                <div class="mensagem <?php echo $tipo_mensagem; ?>">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <h2>✏️ Novo Usuário</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?php echo htmlspecialchars($nome ?? ''); ?>"
                            placeholder="João da Silva"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($email ?? ''); ?>"
                            placeholder="joao@example.com"
                            required>
                    </div>
                    <div class="button-group">
                        <button type="submit">💾 Cadastrar</button>
                        <button type="reset">🔄 Limpar</button>
                    </div>
                </form>
            </div>

            <div class="usuarios-section">
                <h2>📊 Usuários Cadastrados</h2>
                <?php if (count($usuarios) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Data de Cadastro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td class="id"><?php echo htmlspecialchars($usuario['id']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                                    <td class="email"><?php echo htmlspecialchars($usuario['email']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['data_criacao']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="sem-usuarios">
                        Nenhum usuário cadastrado ainda. Complete o formulário acima para começar!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>