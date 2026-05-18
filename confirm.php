<?php
        if($_SERVER["REQUEST_METHOD"] != "POST"){
            header("Location: contact.php");
            exit;
        }
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2>お問い合わせフォーム-確認画面</h2>
    </header>

    <?php

    $name = $_POST["name"];
    $companyName = $_POST["companyName"];
    $email = $_POST["email"];
    $age = $_POST["age"];
    $message = $_POST["message"];

    if($name === ""){
        echo"未入力項目があります";
    }elseif($companyName === ""){
        echo"未入力項目があります";
    }elseif($email === ""){
        echo"未入力項目があります";
    }elseif($age === ""){
        echo"未入力項目があります";
    }elseif($message === ""){
        echo"未入力項目があります";
    }
    
    ?>
    <div class=side>
    <aside>
    <ul>
        <li><a href="">トップページ</a></li>
        <li><a href="">人気投稿</a></li>
        <li><a href="">エンジニアおすすめ商品</a></li>
        <li><a href="">エンジニアおすすめ記事</a></li>
        <li><a href="">投稿ページ</a></li>
    </ul>
    </aside>

    <form action="send.php" method="post">
            <table>
                <tr><th>お名前</th>
                <td><?=htmlspecialchars($name,ENT_QUOTES,'UTF-8')?></td></tr>
                
                <tr><th>会社名</th>
                <td><?=htmlspecialchars($companyName,ENT_QUOTES,'UTF-8')?></td></tr>
                
                <tr><th>メールアドレス</th>
                <td><?=htmlspecialchars($email,ENT_QUOTES,'UTF-8')?></td></tr>
                
                <tr><th>年齢</th>
                <td><?=htmlspecialchars($age,ENT_QUOTES,'UTF-8')?></td></tr>
                
                <tr><th>お問い合わせ内容</th>
                <td><?=htmlspecialchars($message,ENT_QUOTES,'UTF-8')?></td></tr>
            </table>

            <input type="hidden" name="name" value="<?=htmlspecialchars($name,ENT_QUOTES,'UTF-8')?>">
            <input type="hidden" name="companyName" value="<?=htmlspecialchars($companyName,ENT_QUOTES,'UTF-8')?>">
            <input type="hidden" name="email" value="<?=htmlspecialchars($email,ENT_QUOTES,'UTF-8')?>">
            <input type="hidden" name="age" value="<?=htmlspecialchars($age,ENT_QUOTES,'UTF-8')?>">
            <input type="hidden" name="message" value="<?=htmlspecialchars($message,ENT_QUOTES,'UTF-8')?>">

        <div class=submitarea>
        <input type="submit" id="submit" name="submit" value="送信"><br>
        </div>
    </form>
    </div>

    <div class=submit-back>
    <button onclick="history.back()">戻る</button>
    </div>

    

</body>