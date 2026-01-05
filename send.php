<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>送信完了</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="send-page">
    <div class="wrapper">
        <main>
            <h1>お問い合わせフォーム - 送信完了画面</h1>
            
            <?php
                $message = "お問い合わせが送信されました。ありがとうございます！";
                echo "<p class='send-msg'>" . $message . "</p>";
            ?>
            
            <div class="submit-area">
                <a href="contact.php" class="back-link">お問い合わせフォームに戻る</a>
            </div>
        </main>
    </div>
</body>
</html>
<!-- update check -->