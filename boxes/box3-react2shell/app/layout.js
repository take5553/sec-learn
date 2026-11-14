import "./globals.css";

export const metadata = {
  title: "Acme Internal Portal",
  description: "Employee single sign-on",
};

export default function RootLayout({ children }) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
