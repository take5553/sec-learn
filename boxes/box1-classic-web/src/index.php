<?php /* box1: それっぽい企業サイト。管理画面(/backoffice)への導線はページ上に出さない（gobuster で探させる）。 */ ?>
<!doctype html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acme Corp — クラウド業務システム</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="nav"><div class="container">
  <div class="brand">ACME<span>Corp</span></div>
  <nav><ul>
    <li><a href="#">ホーム</a></li>
    <li><a href="#services">サービス</a></li>
    <li><a href="#about">会社情報</a></li>
    <li><a href="#contact">お問い合わせ</a></li>
  </ul></nav>
</div></header>

<section class="hero"><div class="container">
  <h1>業務を、もっとなめらかに。</h1>
  <p>Acme Corp は中小企業向けのクラウド業務システムを提供しています。見積・請求・在庫管理をひとつに。</p>
  <a class="btn" href="#contact">お問い合わせ</a>
</div></section>

<section id="services"><div class="container">
  <div class="grid">
    <div class="card"><div class="badge">⚡</div><h3>かんたん導入</h3><p>最短1日でご利用開始。既存データの移行もサポートします。</p></div>
    <div class="card"><div class="badge">🔒</div><h3>安心のセキュリティ</h3><p>通信の暗号化と定期バックアップで大切なデータを守ります。</p></div>
    <div class="card"><div class="badge">📈</div><h3>成長を可視化</h3><p>ダッシュボードで売上と在庫をリアルタイムに把握できます。</p></div>
  </div>
</div></section>

<footer class="footer"><div class="container">
  <div>© 2026 Acme Corp. All rights reserved.</div>
  <div><a href="#">プライバシー</a> ・ <a href="#">利用規約</a></div>
</div></footer>
</body>
</html>
