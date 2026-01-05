<?php
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
$name = $_POST['name'] ?? '';
$companyName = $_POST['companyName'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$message = $_POST['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="confirm-page">
<header><h2>お問い合わせフォーム - 確認画面</h2></header>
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
    <table class="form-table">
        <tr><th>お名前</th><td><?php echo h($name); ?></td></tr>
        <tr><th>会社名</th><td><?php echo h($companyName); ?></td></tr>
        <tr><th>メールアドレス</th><td><?php echo h($email); ?></td></tr>
        <tr><th>年齢</th><td><?php echo h($age); ?></td></tr>
        <tr><th>お問い合わせ内容</th><td><?php echo nl2br(h($message)); ?></td></tr>
    </table>

    <form action="send.php" method="post">
        <input type="hidden" name="name" value="<?php echo h($name); ?>">
        <input type="hidden" name="companyName" value="<?php echo h($companyName); ?>">
        <input type="hidden" name="email" value="<?php echo h($email); ?>">
        <input type="hidden" name="age" value="<?php echo h($age); ?>">
        <input type="hidden" name="message" value="<?php echo h($message); ?>">

        <div class="submit-area">
            <button type="button" onclick="history.back()">戻る</button>
            <input class="submit" type="submit" value="送信">
        </div>
    </form>
</main>
    </div>

    <footer></footer>
    <script src="style.js"></script>
</body>
</html>
<!-- update check -->