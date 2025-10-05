<?php
// 文字コードをUTF-8に
mb_language("Japanese");
mb_internal_encoding("UTF-8");

// 入力値を取得
$name = htmlspecialchars($_POST['name'], ENT_QUOTES);
$email = htmlspecialchars($_POST['email'], ENT_QUOTES);
$message = htmlspecialchars($_POST['message'], ENT_QUOTES);

// メール送信先
$to = "sennenhime0@yahoo.co.jp"; // ←ここを自分のメールアドレスに変更
$subject = "【Bloom & Grace】お便りが届きました";
$body = "お名前: $name\nメール: $email\nメッセージ:\n$message";

// メール送信
$success = mb_send_mail($to, $subject, $body);

// 結果に応じて表示
if ($success) {
  echo "お便りが静かに届きました。ありがとうございました。";
} else {
  echo "申し訳ありません、風がうまく運べなかったようです。";
}
?>
