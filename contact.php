<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="input-page">
<header><h2>お問い合わせフォーム</h2></header>
    <div class="wrapper">
        <aside>
            <ul class="sidebar-menu">
                <li><a href="#">トップページ</a></li>
                <li><a href="#">人気投稿</a></li>
                <li><a href="#">エンジニアおすすめ商品</a></li>
                <li><a href="#">エンジニアおすすめ記事</a></li>
                <li><a href="#">投稿ページ</a></li>
            </ul>
        </aside>
        <main>
            <div class="contact-page">
                <form id="contactForm" action="confirm.php" method="post">
                    <table class="form-table">
                        <tr><th>お名前</th><td><input type="text" id="name" name="name"></td></tr>
                        <tr><th>会社名</th><td><input type="text" id="companyName" name="companyName"></td></tr>
                        <tr><th>メールアドレス</th><td><input type="email" id="email" name="email"></td></tr>
                        <tr><th>年齢</th><td><input type="number" id="age" name="age"></td></tr>
                        <tr><th>お問い合わせ内容</th><td><textarea id="message" name="message" placeholder="お問い合わせ内容"></textarea></td></tr>
                    </table>
                        <input type="hidden" id="bgIndex" name="bgIndex" value="0">
                <div class="submit-area">
                    <input class="submit" type="submit" value="送信">
                </div>
                </form>
            </div>
        </main>

    </div>

<footer>
    <p class="footer-text">横のボタンを押すとfooterの背景色が変わります。</p>
    <input type="button" id="colorBtn" value="押してみてね！">
</footer>
<br>

    <script src="style.js"></script>
</body>
</html>
<!-- update check -->