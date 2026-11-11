#!/bin/sh
set -e
# SSH ホスト鍵と実行ディレクトリを用意して sshd を起動（バックグラウンド）
mkdir -p /run/sshd
/usr/sbin/sshd
# apache を前面で（コンテナのメインプロセス）
exec apache2-foreground
