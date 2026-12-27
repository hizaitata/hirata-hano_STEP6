<?php
// フォームからPOST送信で来たかどうかをチェック
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit; 
}
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

$name    = $_POST["name"] ?? '';
$company = $_POST["companyname"] ?? '';
$email   = $_POST["email"] ?? '';
$age     = $_POST["age"] ?? '';
$message = $_POST["message"] ?? '';

$errors = [];
if (empty($name))    $errors[] = 'お名前を入力してください。';
if (empty($companyname)) $errors[] = '会社名を入力してください。';
if (empty($email))   $errors[] = 'メールアドレスを入力してください。';
if ($age === '')     $errors[] = '年齢を入力してください。';
if (empty($message)) $errors[] = 'お問い合わせ内容を入力してください。';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
 <header>
    <h2>お問い合わせフォーム - 確認画面</h2>
 </header>

 <div class="sidebar">
    <ul type="disc">
        <li><a href="https://wikiwiki.jp/kairoparknew/snsdev/02">トップページ</a></li>
        <li><a href="https://wikiwiki.jp/kairoparknew/snsdev/03">人気投稿</a></li>
        <li><a href="https://wikiwiki.jp/kairoparknew/snsdev/04">エンジニアおすすめ商品</a></li>
        <li><a href="https://wikiwiki.jp/kairoparknew/snsdev/05">エンジニアおすすめ記事</a></li>
        <li><a href="https://wikiwiki.jp/kairoparknew/snsdev/06">投稿ページ</a></li>
    </ul>
</div>
    <script src="script.js"></script>
     <form action="send.php" method="post">
    <table class="form-table">
        <tr>
            <th>お名前</th>
            <td><input type="text" name="name" class="input-text-box" required><?= h($name) ?>" readonly></td>
        </tr>
        <tr>
            <th>会社名</th>
            <td><input type="text" name="company" class="input-text-box" required><?= h($company) ?>" readonly></td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td><input type="email" name="email" class="input-text-box" required><?= h($email) ?>" readonly></td>
        </tr>
        <tr>
            <th>年齢</th>
            <td><input type="number" name="age" class="input-text-box" required><?= h($age) ?>" readonly></td>
        </tr>
        <tr>
            <th>お問い合わせ内容</th>
            <td><textarea name="message" rows="5" class="input-textarea" placeholder="お問い合わせ内容" required><?= h($message) ?></textarea></td>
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