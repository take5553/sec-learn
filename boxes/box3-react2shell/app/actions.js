"use server";

/**
 * ログイン用の Server Action。
 *
 * 教材上のポイント: この関数の中身は「ごく普通のログイン処理」でよい。
 * CVE-2025-55182 の脆弱性はアプリのこのコードではなく、Next.js が
 * Server Action のリクエストボディ（React Flight 形式）を復元する
 * デシリアライザ側にある。つまり「Server Action が 1 つ存在して
 * POST 経路が有効になっている」だけで PoC が成立する。
 */
export async function login(formData) {
  const email = String(formData.get("email") ?? "");
  // 認証ロジックは教材に不要なので、常に失敗として扱う（副作用なし）。
  console.log(`[portal] login attempt: ${email || "(empty)"}`);
}
