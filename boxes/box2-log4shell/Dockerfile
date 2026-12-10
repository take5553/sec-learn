# box2: Log4Shell (CVE-2021-44228)。vulhub/solr:8.11.0（Apache Solr 8.11.0 / Log4j 2.14.1）を土台に、
# ハンズオン用の薄い追加だけを被せるラッパ。脆弱性そのもの（Solr/Log4j の構成・root 実行）は一切いじらない。
#   ・追加1: python3 … box1 で学んだ PTY 安定化（python3 -c 'import pty; pty.spawn("/bin/bash")'）を
#            box2 でも試せるようにする。ベースは Debian 8 (jessie, EOL) で既定 apt リポジトリが消えているため、
#            archive.debian.org から入れる（jessie の python3 は 3.4 系。pty は stdlib なので安定化に十分）。
#   ・追加2: /root/root.txt … 一撃 RCE で取った root シェルで cat する CTF 定番フラグ（box1/box3 と統一）。
# ⚠️ 教育用。インターネットに公開しないこと。Solr は root 実行＝一撃 RCE でそのまま root（教材の狙いどおり）。
FROM vulhub/solr:8.11.0

# ベースは root 実行（uid=0）。apt は EOL の jessie 用に archive を向ける。
#   ・sources.list.d の jessie-backports 残骸は 404 になるので除去。
#   ・Release/署名が期限切れのため trusted=yes + Check-Valid-Until=false で取得を通す（教材ラボ限定の緩和）。
RUN rm -f /etc/apt/sources.list.d/* \
    && printf 'deb [trusted=yes] http://archive.debian.org/debian/ jessie main\n' > /etc/apt/sources.list \
    && apt-get -o Acquire::Check-Valid-Until=false update \
    && apt-get install -y --no-install-recommends --allow-unauthenticated python3 \
    && rm -rf /var/lib/apt/lists/*

# CTF 定番の root フラグ（固定値。root でのみ読める＝一撃 RCE で root を取ってから cat する）。
RUN printf 'c40364e7db05c4940778feab2dacfcb0\n' > /root/root.txt \
    && chmod 600 /root/root.txt

# ENTRYPOINT / CMD はベース（bash /docker-entrypoint.sh → solr -f -force -p 8983 …）を継承。起動挙動は不変。
