# 攻撃箱: gobuster / hydra / nc / curl / python3 を備えた軽量 Debian ベース。
# フル Kali は重いので、ハンズオンに必要なツールだけを入れる方針。
FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive
# hydra / ncat(nc) / curl / python3 / git などを導入
RUN apt-get update && apt-get install -y --no-install-recommends \
      hydra \
      ncat \
      curl \
      ca-certificates \
      python3 \
      python3-pip \
      git \
      less \
      iproute2 \
      dnsutils \
    && rm -rf /var/lib/apt/lists/*

# gobuster は Debian 標準リポジトリに無いため公式リリースバイナリを導入する。
# TODO: バージョンを確定し、必要なら checksum 検証を追加する。
ARG GOBUSTER_VERSION=3.6.0
RUN curl -fsSL -o /tmp/gobuster.tar.gz \
      "https://github.com/OJ/gobuster/releases/download/v${GOBUSTER_VERSION}/gobuster_Linux_x86_64.tar.gz" \
    && tar -xzf /tmp/gobuster.tar.gz -C /usr/local/bin gobuster \
    && rm -f /tmp/gobuster.tar.gz \
    && gobuster version || true

WORKDIR /root
# PoC を同梱。辞書(SecLists)は当日コンテナ内で git clone する（docs/handson/00 参照）。
COPY wordlists/ /root/wordlists/
COPY exploits/  /root/exploits/

# 常駐させておき、`docker compose exec attacker bash` で入る
CMD ["sleep", "infinity"]
