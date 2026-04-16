<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>入力内容確認</title>
    
</head>
<body>
    <h1>入力内容確認</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $age = $_POST["age"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $address = $_POST["address"];
        $question = $_POST["question"];
        $gender = $_POST["gender"]; 


        if (!preg_match("/^[ぁ-んァ-ヶー一-龠ａ-ｚＡ-Ｚa-zA-Z]+$/u", $name)) {
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } else {
            echo "<h3>名前：$name</h3>";
        }
        if (!is_numeric($age) || $age < 0 || $age > 150) {
            echo "<p>年齢は0から150の間で入力してください。</p>";
        } else {
            echo "<h3>年齢：$age</h3>";
        }
        if (!preg_match("/^[0-9-]+$/", $phone)) {
            echo "<p>電話番号は半角数字とハイフンのみ使用できます</p>";
        } else {
            echo "<h3>電話番号：$phone</h3>";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "メールアドレスの形式が正しくありません。";
        } else {
            echo "<h3>メールアドレス：$email</h3>";
        }
        if (!preg_match("/^[ぁ-んァ-ヶー一-龠ａ-ｚＡ-Ｚa-zA-Z]+$/u", $address)) {
            echo "<p>住所はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        } else {
            echo "<h3>住所：$address</h3>";
        }
        echo "<h3>質問：$question</h3>";
        echo "<h3>性別：$gender</h3>";
    }
    ?>
</body>
</html>

