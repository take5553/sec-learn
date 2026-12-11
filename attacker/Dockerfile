# 攻撃箱: Kali ベース。ハンズオンに必要なツールを入れ、既定ユーザーを kali にする（プロンプト kali@attacker）。
# Kali リポジトリに gobuster / hydra があるので個別導入でよい（フル Kali メタパッケージは入れない）。
FROM kalilinux/kali-rolling

ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update && apt-get install -y --no-install-recommends \
      gobuster \
      hydra \
      ncat \
      netcat-traditional \
      curl \
      ca-certificates \
      python3 \
      python3-requests \
      iproute2 \
      iputils-ping \
      dnsutils \
      procps \
      tmux \
      vim \
      nano \
      openssh-client \
      sudo \
      less \
      default-jre-headless \
    && rm -rf /var/lib/apt/lists/*
# python3-requests: box3(React2Shell) の PoC exploit.py が requests を使うため。
# default-jre-headless: box2(Log4Shell) の JNDI サーバ(JNDI-Exploit-Kit.jar)を動かすため。
#   jar 本体は巨大なのでイメージに焼かず、当日 ~/exploits/box2/fetch-jndi-kit.sh で取得する
#   （辞書と同じ「必要分だけ取得」方針）。JRE で動かない場合は kit 公式 Docker(JDK8)を使う。

# 既定ユーザー kali（パスワード kali、sudo は NOPASSWD）。プロンプトは kali@attacker。
RUN useradd -m -s /bin/bash kali \
    && echo 'kali:kali' | chpasswd \
    && usermod -aG sudo kali \
    && printf 'kali ALL=(ALL) NOPASSWD:ALL\n' > /etc/sudoers.d/kali \
    && chmod 440 /etc/sudoers.d/kali

# tmux をマウス操作可能に（ペイン切替・スクロール・リサイズをマウスで。3ペイン運用の box2 で特に便利）。
RUN printf 'set -g mouse on\n' > /home/kali/.tmux.conf

# box1/box2 の PoC を同梱。辞書(SecLists)と box3(React2Shell)の exploit.py は
# 手順書どおり当日ネットから取得する（docs/handson/01, 03）＝react2shell/ は README のみ入る。
COPY exploits/ /home/kali/exploits/
RUN mkdir /home/kali/wl \
    && curl -fSsL -o /home/kali/wl/common.txt https://github.com/danielmiessler/SecLists/raw/master/Discovery/Web-Content/common.txt \
    && curl -fSsL -o /home/kali/wl/rockyou-75.txt https://github.com/danielmiessler/SecLists/raw/master/Passwords/Leaked-Databases/rockyou-75.txt \
    && curl -fSsL -o /home/kali/exploits/box2/JNDI-Exploit-Kit.jar https://github.com/pimps/JNDI-Exploit-Kit/releases/download/v1.1/JNDI-Exploit-Kit.jar \
    && curl -fSsL -o /home/kali/exploits/react2shell/exploit.py https://github.com/surajhacx/react2shellpoc/raw/main/exploit.py

RUN chown -R kali:kali /home/kali

USER kali
WORKDIR /home/kali

# 常駐。`make attack` で入る（kali@attacker）。
CMD ["sleep", "infinity"]
