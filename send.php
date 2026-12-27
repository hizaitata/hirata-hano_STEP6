
<?php
mb_language("Japanese");
mb_internal_encoding("UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

$to = "123@example.com";
$subject = "お問い合わせがありました";

$name    = $_POST["name"] ?? '未入力';
$company = $_POST["companyname"] ?? '未入力';
$email   = $_POST["email"] ?? '未入力';
$age     = $_POST["age"] ?? '未入力';
$message = $_POST["message"] ?? '未入力';

// メールの組み立て（会社名・年齢も追加）
$body = "Webサイトからお問い合わせがありました。\n\n";
$body .= "【お名前】\n" . $name . "\n\n";
$body .= "【会社名】\n" . $company . "\n\n";
$body .= "【メールアドレス】\n" . $email . "\n\n";
$body .= "【年齢】\n" . $age . "\n\n";
$body .= "【お問い合わせ内容】\n" . $message . "\n";

$from_email = "noreply@example.com";
$headers = "From: " . $from_email . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

$is_sent = mb_send_mail($to, $subject, $body, $headers);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 送信完了画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>お問い合わせフォーム - 送信完了画面</h1>
    <p>
        <?php if ($is_sent): ?>
            お問い合わせを送信しました。ありがとうございます。
        <?php else: ?>
            送信に失敗しました。時間をおいて再度お試しください。
        <?php endif; ?>
    </p>
    <input type="button" value="お問合せフォームに戻る" onclick="location.href='contact.php'">
</body>
</html>
