<?php
        if($_SERVER["REQUEST_METHOD"] != "POST"){
            header("Location: http://localhost:8080/php/contact.php");
            exit;
        }
?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム-送信完了画面</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>お問い合わせフォーム-送信完了画面</h1>
    </header>
    <?php
        $name = $_POST["name"];
        $companyName = $_POST["companyName"];
        $email = $_POST["email"];
        $age = $_POST["age"];
        $message = $_POST["message"];

        $mail = 
        "お名前:".$name.
        "会社名:".$companyName.
        "メールアドレス：".$email.
        "年齢:".$age.
        "お問い合わせ内容:".$message;

        $result = mail(
        "test@gmail.com",
        "お問い合わせフォーム",
        $mail
        );

        if($result){
            echo"お問い合わせが送信されました。ありがとうございます！";
        }else{
            echo"メール送信に失敗しました。";
        }
    ?>

    <br>
    <a href="http://localhost:8080/php/contact.php">お問い合わせフォームに戻る</a>

</body>
</html>