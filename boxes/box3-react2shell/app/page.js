import { login } from "./actions";

export default function Page() {
  return (
    <main className="wrap">
      <div className="card">
        <div className="brand">
          <span className="logo">▲</span>
          <span className="brand-name">Acme Internal Portal</span>
        </div>

        <h1>Sign in to your account</h1>
        <p className="sub">Use your corporate credentials to continue.</p>

        <form className="form" action={login}>
          <label>
            <span>Email</span>
            <input
              type="email"
              name="email"
              autoComplete="username"
              placeholder="you@acme.example"
              required
            />
          </label>
          <label>
            <span>Password</span>
            <input
              type="password"
              name="password"
              autoComplete="current-password"
              placeholder="••••••••"
              required
            />
          </label>
          <button type="submit">Sign in</button>
        </form>

        <p className="note">
          Trouble signing in? Contact <span>it-help@acme.example</span>.
        </p>
      </div>

      <footer className="foot">© 2026 Acme Corp — Authorized use only</footer>
    </main>
  );
}
