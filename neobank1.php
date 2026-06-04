<?php

class Account
{
    protected string $number;
    protected string $type;
    protected float $balance;

    public function __construct(string $number, string $type, float $balance)
    {
        $this->number = $number;
        $this->type = $type;
        $this->balance = $balance;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw(float $amount): void
    {
        if ($amount > 0) {
            $this->balance -= $amount;
        }
    }
}

// Criar duas contas com saldos iniciais
$account1 = new Account('123456-7', 'Corrente', 1500.00);
$account2 = new Account('987654-3', 'Poupança', 800.00);

// Armazenar os saldos iniciais
$initialBalance1 = $account1->getBalance();
$initialBalance2 = $account2->getBalance();

// Registrar as movimentações
$movements = [];

// Conta 1: Depósito de R$ 500.00
$amount1 = 500.00;
$account1->deposit($amount1);
$movements[] = [
    'account' => $account1,
    'initialBalance' => $initialBalance1,
    'movement' => '+R$ ' . number_format($amount1, 2, ',', '.'),
    'movementAmount' => $amount1,
    'type' => 'deposit'
];

// Conta 2: Saque de R$ 1200.00 (deixará negativa)
$amount2 = 1200.00;
$account2->withdraw($amount2);
$movements[] = [
    'account' => $account2,
    'initialBalance' => $initialBalance2,
    'movement' => '-R$ ' . number_format($amount2, 2, ',', '.'),
    'movementAmount' => -$amount2,
    'type' => 'withdraw'
];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Bank - Movimentações Bancárias</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f7f8fb;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 24px;
        }

        header {
            background-color: #003366;
            color: #ffffff;
            padding: 18px 24px;
            margin: 0;
        }

        header h1 {
            margin: 0;
        }

        h2 {
            color: #003366;
            margin-top: 24px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 10px;
            border: 1px solid #d3d7dd;
            text-align: left;
        }

        th {
            background-color: #e8eef5;
            font-weight: bold;
            color: #003366;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .negative-balance {
            color: #c00;
            font-weight: bold;
        }

        .positive-status {
            color: #009900;
            font-weight: bold;
        }

        .negative-status {
            color: #c00;
            font-weight: bold;
        }

        footer {
            background-color: #003366;
            color: #ffffff;
            padding: 18px 24px;
            margin-top: 24px;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Neo Bank</h1>
    </header>

    <div class="container">
        <h2>Movimentações Bancárias</h2>
        <p>Simulação de depósitos e saques realizados nas contas.</p>

        <table>
            <thead>
                <tr>
                    <th>Número da Conta</th>
                    <th>Tipo da Conta</th>
                    <th>Saldo Inicial</th>
                    <th>Movimentação</th>
                    <th>Saldo Final</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movements as $movement) : ?>
                    <?php 
                        $finalBalance = $movement['account']->getBalance();
                        $situation = $finalBalance >= 0 ? 'Saldo positivo' : 'Conta negativa';
                        $situationClass = $finalBalance >= 0 ? 'positive-status' : 'negative-status';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($movement['account']->getNumber(), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($movement['account']->getType(), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>R$ <?php echo number_format($movement['initialBalance'], 2, ',', '.'); ?></td>
                        <td><?php echo $movement['movement']; ?></td>
                        <td class="<?php echo $finalBalance < 0 ? 'negative-balance' : ''; ?>">
                            R$ <?php echo number_format($finalBalance, 2, ',', '.'); ?>
                        </td>
                        <td class="<?php echo $situationClass; ?>">
                            <?php echo $situation; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>Neo Bank - Todos os direitos reservados.</p>
    </footer>
</body>
</html>
