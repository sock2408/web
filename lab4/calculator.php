<?php
declare(strict_types=1);

/**
 * Выполняет арифметическую операцию над двумя числами.
 *
 * @param float  $num1     Первое число.
 * @param float  $num2     Второе число.
 * @param string $operator Оператор: +, -, *, /.
 *
 * @return float|null Результат вычисления или null, если операция невозможна
 *                    (неизвестный оператор или деление на ноль).
 */
function calculate(float $num1, float $num2, string $operator): ?float
{
    switch ($operator) {
        case '+':
            return $num1 + $num2;
        case '-':
            return $num1 - $num2;
        case '*':
            return $num1 * $num2;
        case '/':
            return $num2 == 0.0 ? null : $num1 / $num2;
        default:
            return null;
    }
}

$result = null;
$error = '';

$num1 = '';
$num2 = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и фильтруем значения из формы
    $num1Raw = trim((string) ($_POST['num1'] ?? ''));
    $num2Raw = trim((string) ($_POST['num2'] ?? ''));
    $operatorRaw = trim((string) ($_POST['operator'] ?? '+'));

    // Сохраняем введённые значения для повторного вывода в форме
    $num1 = $num1Raw;
    $num2 = $num2Raw;
    $operator = in_array($operatorRaw, ['+', '-', '*', '/'], true) ? $operatorRaw : '+';

    if ($num1Raw === '' || $num2Raw === '' || !is_numeric($num1Raw) || !is_numeric($num2Raw)) {
        $error = 'Введите корректные числовые значения.';
    } else {
        $num1Float = (float) $num1Raw;
        $num2Float = (float) $num2Raw;

        $calcResult = calculate($num1Float, $num2Float, $operator);

        if ($calcResult === null) {
            $error = $operator === '/'
                ? 'Деление на ноль невозможно.'
                : 'Неизвестный оператор.';
        } else {
            $result = $calcResult;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор</title>
</head>
<body>

<h1>Калькулятор</h1>

<?php if ($error !== ''): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<?php if ($result !== null): ?>
    <p>
        <strong>
            Результат:
            <?= htmlspecialchars((string) $result, ENT_QUOTES, 'UTF-8') ?>
        </strong>
    </p>
<?php endif; ?>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">

    <p>
        <label for="num1">Число 1</label><br>
        <input
            type="text"
            name="num1"
            id="num1"
            value="<?= htmlspecialchars($num1, ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </p>

    <p>
        <label for="operator">Оператор</label><br>
        <select name="operator" id="operator">
            <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
            <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
            <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
            <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
        </select>
    </p>

    <p>
        <label for="num2">Число 2</label><br>
        <input
            type="text"
            name="num2"
            id="num2"
            value="<?= htmlspecialchars($num2, ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </p>

    <button type="submit">Считать!</button>

</form>

</body>
</html>
