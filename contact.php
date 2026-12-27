<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム</h2>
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

    <footer>
        <form id="contactForm" action="confirm.php" method="post" novalidate>
            <table class="form-table">
                <tr>
                    <th>お名前</th>
                    <td><input type="text" id="name" name="name" class="input-text-box" required></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><input type="text" id="companyname" name="companyname" class="input-text-box" required></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><input type="email" id="email" name="email" class="input-text-box" required></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><input type="number" id="age" name="age" class="input-text-box" required></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><textarea id="message" name="message" rows="5" class="input-textarea" placeholder="お問い合わせ内容" required></textarea></td>
                </tr>
            </table>
            <br>
            <input type="submit" value="送信">
        </form>
        <br>
        <h3>横のボタンを押すとfooterの背景色が変わります</h3>
        <br>
        <input type="button" id="colorBtn" value="押してみてね！">
    </footer>

    <script src="script.js"></script>
</body>
</html>
