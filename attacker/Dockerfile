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
      iproute2 \
      iputils-ping \
      dnsutils \
      procps \
      tmux \
      openssh-client \
      sudo \
      less \
    && rm -rf /var/lib/apt/lists/*

# 既定ユーザー kali（パスワード kali、sudo は NOPASSWD）。プロンプトは kali@attacker。
RUN useradd -m -s /bin/bash kali \
    && echo 'kali:kali' | chpasswd \
    && usermod -aG sudo kali \
    && printf 'kali ALL=(ALL) NOPASSWD:ALL\n' > /etc/sudoers.d/kali \
    && chmod 440 /etc/sudoers.d/kali

# PoC を同梱。辞書(SecLists)は手順書どおり必要分だけ curl で取得する（docs/handson/01）。
COPY exploits/ /home/kali/exploits/
RUN chown -R kali:kali /home/kali

USER kali
WORKDIR /home/kali

# 常駐。`make attack` で入る（kali@attacker）。
CMD ["sleep", "infinity"]
