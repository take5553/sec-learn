# box1: 意図的に脆弱な古典 Web（Apache + PHP）。
# 攻撃チェーン: gobuster で /admin-login 発見 → hydra でブルートフォース →
#   ログイン後のアップロード機能 → /admin/uploads に shell.php を設置 →
#   ブラウザで直接アクセスして実行 → 攻撃箱へリバースシェル。
FROM php:8.2-apache

# アップロードされた PHP がそのまま実行される（＝案A・直実行型）前提。
# uploads ディレクトリの PHP 実行を無効化しない（教材のため）。
# Options +Indexes による一覧露出や weak-cred ユーザーの seed は src/ 側で実装する。
COPY src/ /var/www/html/

# TODO:
#  - src/ に 1 枚ペラのトップ、/admin-login（弱い資格情報）、ログイン後のアップロード機能、
#    /admin/uploads（Options +Indexes で一覧が見える）を実装する。
#  - アップロード先に実行権限が残る構成にする（案A）。
#  - weak-cred は .gitleaksignore で意図的許可であることを明示する。

EXPOSE 80
