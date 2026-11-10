# box1: 意図的に脆弱な古典 Web（Apache + PHP）。
# 攻撃チェーン: gobuster で /admin_login 発見 → hydra でブルートフォース →
#   ログイン後のアップロード機能 → /admin/uploads に shell.php を設置 →
#   ブラウザで直接アクセスして実行 → 攻撃箱へリバースシェル（案A・直実行型）。
FROM php:8.2-apache

COPY src/ /var/www/html/
COPY apache-lab.conf /etc/apache2/conf-enabled/lab.conf

# アップロード先を用意し www-data が書き込めるようにする
RUN mkdir -p /var/www/html/admin/uploads \
    && chown -R www-data:www-data /var/www/html/admin/uploads

EXPOSE 80
