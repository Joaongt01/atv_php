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
}

class Customer
{
    protected string $firstName;
    protected string $lastName;
    protected string $email;
    protected array $accounts;

    public function __construct(string $firstName, string $lastName, string $email, array $accounts = [])
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->accounts = $accounts;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAccounts(): array
    {
        return $this->accounts;
    }
}

// Criar três contas bancárias
$accounts = [
    new Account('123456-7', 'Corrente', 2500.00),
    new Account('987654-3', 'Poupança', 5000.00),
    new Account('555888-9', 'Investimento', -150.50)
];

// Criar cliente com as contas
$customer = new Customer('João Silva', 'Santos', 'joao.silva@neobank.com', $accounts);

// Contar contas com saldo positivo e negativo
$positiveAccounts = 0;
$negativeAccounts = 0;

foreach ($customer->getAccounts() as $account) {
    if ($account->getBalance() >= 0) {
        $positiveAccounts++;
    } else {
        $negativeAccounts++;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Bank - Painel do Cliente</title>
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

        .client-info {
            background-color: #e8eef5;
            padding: 16px;
            border-radius: 4px;
            margin-top: 24px;
            margin-bottom: 24px;
        }

        .client-info h2 {
            color: #003366;
            margin: 0 0 12px 0;
            font-size: 24px;
        }

        .client-info p {
            margin: 8px 0;
            color: #333;
        }

        .client-info .label {
            font-weight: bold;
            color: #003366;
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

        .summary {
            background-color: #f0f4f8;
            padding: 16px;
            border-radius: 4px;
            margin-top: 24px;
            border-left: 4px solid #003366;
        }

        .summary p {
            margin: 8px 0;
            color: #333;
        }

        .summary .label {
            font-weight: bold;
            color: #003366;
        }

        .summary-row {
            display: flex;
            justify-content: space-around;
            margin-top: 16px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .summary-item {
            text-align: center;
            padding: 12px 16px;
            background-color: #ffffff;
            border-radius: 4px;
            border: 1px solid #d3d7dd;
        }

        .summary-item-value {
            font-size: 24px;
            font-weight: bold;
            color: #003366;
        }

        .summary-item-label {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        .positive {
            color: #009900;
        }

        .negative {
            color: #c00;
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
        <!-- Informações do Cliente -->
        <div class="client-info">
            <h2><?php echo htmlspecialchars($customer->getFullName(), ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><span class="label">E-mail:</span> <?php echo htmlspecialchars($customer->getEmail(), ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <!-- Tabela de Contas -->
        <h2>Minhas Contas</h2>
        <table>
            <thead>
                <tr>
                    <th>Número da Conta</th>
                    <th>Tipo</th>
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customer->getAccounts() as $account) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($account->getNumber(), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($account->getType(), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="<?php echo $account->getBalance() < 0 ? 'negative-balance' : ''; ?>">
                            R$ <?php echo number_format($account->getBalance(), 2, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Resumo de Contas -->
        <div class="summary">
            <p><span class="label">Total de contas:</span> <?php echo count($customer->getAccounts()); ?></p>
            <div class="summary-row">
                <div class="summary-item">
                    <div class="summary-item-value positive"><?php echo $positiveAccounts; ?></div>
                    <div class="summary-item-label">Contas com saldo positivo</div>
                </div>
                <div class="summary-item">
                    <div class="summary-item-value negative"><?php echo $negativeAccounts; ?></div>
                    <div class="summary-item-label">Contas com saldo negativo</div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>Neo Bank - Todos os direitos reservados.</p>
    </footer>
</body>
</html>
