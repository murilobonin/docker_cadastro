<?php
$host     = 'db';
$dbname   = 'cadastro';
$user     = 'usuario';
$password = 'senha123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $sobrenome = trim($_POST['sobrenome'] ?? '');
    $endereco  = trim($_POST['endereco'] ?? '');

    if ($nome && $sobrenome && $endereco) {
        $stmt = $pdo->prepare("INSERT INTO pessoas (nome, sobrenome, endereco) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $sobrenome, $endereco]);
        $mensagem = 'Cadastro realizado com sucesso!';
    } else {
        $mensagem = 'Preencha todos os campos.';
    }
}

$pessoas = $pdo->query("SELECT * FROM pessoas ORDER BY criado_em DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Pessoas</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            color: #333;
        }

        header {
            background: #1a73e8;
            color: white;
            padding: 20px 40px;
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        h2 {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: #1a73e8;
            border-bottom: 2px solid #e8f0fe;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #555;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: border 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26,115,232,0.15);
        }

        button {
            background: #1a73e8;
            color: white;
            border: none;
            padding: 11px 28px;
            border-radius: 6px;
            font-size: 0.95rem;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        button:hover { background: #1558b0; }

        .mensagem {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            background: #e6f4ea;
            color: #2d6a4f;
            border-left: 4px solid #34a853;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th {
            background: #f8f9fa;
            text-align: left;
            padding: 10px 14px;
            color: #555;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e0e0e0;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8f9fe; }

        .empty {
            text-align: center;
            color: #999;
            padding: 30px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<header>📋 Cadastro de Pessoas</header>

<div class="container">

    <div class="card">
        <h2>Novo Cadastro</h2>

        <?php if ($mensagem): ?>
            <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Ex: João" required>
            </div>
            <div class="form-group">
                <label for="sobrenome">Sobrenome</label>
                <input type="text" id="sobrenome" name="sobrenome" placeholder="Ex: Silva" required>
            </div>
            <div class="form-group">
                <label for="endereco">Endereço</label>
                <input type="text" id="endereco" name="endereco" placeholder="Ex: Rua das Flores, 123" required>
            </div>
            <button type="submit">Cadastrar</button>
        </form>
    </div>

    <div class="card">
        <h2>Pessoas Cadastradas</h2>
        <?php if (empty($pessoas)): ?>
            <p class="empty">Nenhum cadastro encontrado.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Sobrenome</th>
                        <th>Endereço</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pessoas as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['sobrenome']) ?></td>
                            <td><?= htmlspecialchars($p['endereco']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($p['criado_em'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
