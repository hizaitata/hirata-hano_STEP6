<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

$name        = $_POST["name"] ?? '';
$companyname = $_POST["companyname"] ?? '';
$email       = $_POST["email"] ?? '';
$age         = $_POST["age"] ?? '';
$message     = $_POST["message"] ?? '';

$errors = [];
if (trim($name) === '')        $errors[] = 'お名前を入力してください。';
if (trim($companyname) === '') $errors[] = '会社名を入力してください。';
if (trim($email) === '')       $errors[] = 'メールアドレスを入力してください。';
if (trim($age) === '')         $errors[] = '年齢を入力してください。';
if (trim($message) === '')     $errors[] = 'お問い合わせ内容を入力してください。';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>

    <div class="sidebar">
        <ul>
            <li><a href="https://wikiwiki.jp">トップページ</a></li>
            <li><a href="https://wikiwiki.jp">人気投稿</a></li>
            <li><a href="https://wikiwiki.jp">エンジニアおすすめ商品</a></li>
            <li><a href="https://wikiwiki.jp">エンジニアおすすめ記事</a></li>
            <li><a href="https://wikiwiki.jp">投稿ページ</a></li>
        </ul>
    </div>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= h($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="send.php" method="post">
        <table class="form-table">
            <tr>
                <th>お名前</th>
                <td><input type="text" name="name" class="input-text-box" value="<?= h($name) ?>" readonly></td>
            </tr>
            <tr>
                <th>会社名</th>
                <td><input type="text" name="companyname" class="input-text-box" value="<?= h($companyname) ?>" readonly></td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td><input type="email" name="email" class="input-text-box" value="<?= h($email) ?>" readonly></td>
            </tr>
            <tr>
                <th>年齢</th>
                <td><input type="number" name="age" class="input-text-box" value="<?= h($age) ?>" readonly></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td><textarea name="message" class="input-textarea" readonly><?= h($message) ?></textarea></td>
            </tr>
        </table>
        <br>
        <?php if (empty($errors)): ?>
            <input type="submit" value="送信">
            <br>
        <?php endif; ?>
        <br>
        <input type="button" value="戻る" onclick="history.back()">
    </form>
</body>
</html>
