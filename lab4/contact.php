<?php
declare(strict_types=1);

/**
 * Очищает значение поля для использования в письме.
 */
function sanitizeEmailField(string $value): string
{
    $value = trim(strip_tags($value));
    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    return str_replace(["\r", "\n"], '', $value);
}

$mailSent = false;
$mailError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = sanitizeEmailField($_POST['subject'] ?? '');
    $body = sanitizeEmailField($_POST['body'] ?? '');

    if ($subject === '' || $body === '') {
        $mailError = 'Заполните все поля.';
    } else {
        $to = 'lol0615ddb@gmail.com';
        $headers = "From: admin@center.ogu\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        if (mail($to, $subject, $body, $headers)) {
            $mailSent = true;
        } else {
            $mailError = 'Не удалось отправить письмо.';
        }
    }
}
?>

<h2>Обратная связь</h2>

<?php if ($mailSent): ?>
    <p style="color: green;">Сообщение успешно отправлено!</p>
<?php elseif ($mailError !== ''): ?>
    <p style="color: red;"><?= htmlspecialchars($mailError) ?></p>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
    <p>Тема: <br><input type="text" name="subject" required></p>
    <p>Сообщение: <br><textarea name="body" rows="5" required></textarea></p>
    <button type="submit">Отправить</button>
</form>
