# box1: 意図的に脆弱な古典 Web（Apache + PHP）。
# 攻撃チェーン: gobuster で /backoffice 発見（デコイ /blog /news /careers に紛れる）→ hydra でブルートフォース →
#   ログイン後のアップロード機能 → /backoffice/uploads に shell.php を設置 →
#   直接アクセスで www-data シェル（案A）→ ソースの旧パスワード使い回しで SSH 権限昇格 → root.txt。
FROM php:8.2-apache

# シェル安定化(python pty)用の python3、権限昇格シナリオ用の SSH サーバ/sudo、
# 侵入後の操作感のための procps(ps/top) を導入。
RUN apt-get update && apt-get install -y --no-install-recommends \
      openssh-server \
      python3 \
      sudo \
      procps \
      iproute2 \
    && rm -rf /var/lib/apt/lists/* \
    && mkdir -p /run/sshd \
    && ssh-keygen -A

# 管理者ユーザー webadmin。SSH パスワードは inc/auth.php のコメントにある旧パスワードの“使い回し”。
# sudo は全コマンド(NOPASSWD) → SSH ログイン＝実質制圧。
RUN useradd -m -s /bin/bash webadmin \
    && echo 'webadmin:SuperComplexedPassword1234!!!!' | chpasswd \
    && usermod -aG sudo webadmin \
    && printf 'webadmin ALL=(ALL) NOPASSWD:ALL\n' > /etc/sudoers.d/webadmin \
    && chmod 440 /etc/sudoers.d/webadmin

# パスワード認証を許可（デモ用。root の直接ログインは不可）
RUN printf 'PasswordAuthentication yes\nPermitRootLogin no\n' > /etc/ssh/sshd_config.d/lab.conf

# CTF 定番の root フラグ（固定値。root でのみ読める＝sudo で root を取ってから cat する）
RUN printf 'a7f3c9e1b84d0526fa91c7e4d3b60a2f\n' > /root/root.txt \
    && chmod 600 /root/root.txt

COPY src/ /var/www/html/
COPY apache-lab.conf /etc/apache2/conf-enabled/lab.conf
COPY lab-entrypoint.sh /usr/local/bin/lab-entrypoint.sh
RUN chmod +x /usr/local/bin/lab-entrypoint.sh \
    && mkdir -p /var/www/html/backoffice/uploads
RUN curl -fSsL -o /var/www/html/backoffice/uploads/Mangaichi.php https://github.com/pentestmonkey/php-reverse-shell/raw/master/php-reverse-shell.php \
    && sed -i -e 's/127.0.0.1/attacker/' /var/www/html/backoffice/uploads/Mangaichi.php \
    && sed -i -e 's/port = 1234/port = 4444/' /var/www/html/backoffice/uploads/Mangaichi.php
RUN chown -R www-data:www-data /var/www/html/backoffice/uploads

EXPOSE 80 22
# sshd を起動してから apache を前面で走らせる
CMD ["lab-entrypoint.sh"]
