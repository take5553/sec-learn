# box3: React2Shell (CVE-2025-55182)。
# 意図的に脆弱な Next.js 15.5.6（App Router / React Server Components）を厳密固定でビルドする。
#   脆弱性は Next.js 内蔵の react-server-dom-webpack(19.x) のデシリアライザ側にあるため、
#   アプリ本体は「Server Action を 1 つ持つ、それっぽいログイン画面」の最小構成でよい。
#   攻撃チェーン: 細工 multipart POST → Flight デシリアライズでプロトタイプ汚染 → RCE(root)。
# ⚠️ 教育用。インターネットに公開しないこと。root 実行＝取れるシェルも root（教材の狙いどおり）。
FROM node:20-bookworm-slim AS deps
WORKDIR /app
COPY package.json ./
# lockfile は置かず、厳密固定した package.json から install（next@15.5.6 を確実に取得）。
RUN npm install --no-audit --no-fund

FROM node:20-bookworm-slim AS build
WORKDIR /app
ENV NEXT_TELEMETRY_DISABLED=1
COPY --from=deps /app/node_modules ./node_modules
COPY . .
RUN npm run build

FROM node:20-bookworm-slim AS run
WORKDIR /app
ENV NODE_ENV=production
ENV NEXT_TELEMETRY_DISABLED=1
COPY --from=build /app/node_modules ./node_modules
COPY --from=build /app/.next ./.next
COPY --from=build /app/package.json ./package.json
COPY --from=build /app/next.config.js ./next.config.js
# CTF 定番の root フラグ（固定値。Node を root 実行＝未認証 RCE で取った root シェルで cat する。box1/box2 と統一）。
RUN printf '160544f0c28815f1830b456ac40366f6\n' > /root/root.txt \
    && chmod 600 /root/root.txt
EXPOSE 3000
# 0.0.0.0:3000 で待受（start スクリプトで指定）。攻撃箱から box3-react2shell.local:3000 で到達。
CMD ["npm", "run", "start"]
