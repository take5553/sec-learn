/**
 * box3-react2shell の Next.js 設定（最小）。
 *
 * ⚠️ 脆弱性(CVE-2025-55182)は Next.js 15.5.6 が内蔵する react-server-dom-webpack の
 *    デシリアライザ側にある。ここに特別な「穴」を開ける設定は不要で、
 *    Server Action を持つ素の App Router アプリであれば PoC が通る。
 */
/** @type {import('next').NextConfig} */
const nextConfig = {};

module.exports = nextConfig;
