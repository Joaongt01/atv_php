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
    public string $firstName;
    public string $lastName;
    public array $accounts;

    public function __construct(string $firstName, string $lastName, array $accounts = [])
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->accounts = $accounts;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }
}

$account1 = new Account('123456-7', 'Corrente', 1500.50);
$account2 = new Account('765432-1', 'Poupança', -250.75);
$customer = new Customer('Ana', 'Pereira', [$account1, $account2]);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Bank - Dados do Cliente</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .negative-balance {
            color: #c00;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f7f8fb;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 24px;
        }

        header,
        footer {
            background-color: #003366;
            color: #ffffff;
            padding: 18px 24px;
        }

        header h1,
        footer p {
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            padding: 12px 10px;
            border: 1px solid #d3d7dd;
            text-align: left;
        }

        th {
            background-color: #e8eef5;
        }
    </style>
</head>
<body>
<?php
if (file_exists('header.php')) {
    include 'header.php';
} else {
    echo '<header><h1>Neo Bank</h1><p>Identidade visual do banco.</p></header>';
}
?>

<div class="container">
    <h2>Dados bancários do cliente</h2>
    <p>Cliente: <?php echo htmlspecialchars($customer->getFullName(), ENT_QUOTES, 'UTF-8'); ?></p>

    <table>
        <thead>
            <tr>
                <th>Número da conta</th>
                <th>Tipo da conta</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customer->accounts as $account) : ?>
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
</div>

<?php
if (file_exists('footer.php')) {
    include 'footer.php';
} else {
    echo '<footer><p>Neo Bank - Todos os direitos reservados.</p></footer>';
}
?>
</body>
</html>
