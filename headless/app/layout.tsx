import type { Metadata } from "next";
import localFont from "next/font/local";
import "./globals.css";
import { AppProviders } from "@/components/AppProviders";
import { buildFontStylesCss, getFontStyles } from "@/lib/wordpress";

// Self-hosted to avoid a render-blocking fetch to Google Fonts.
// Files sourced from Fontsource (Inter variable + DM Mono 400/500).
const inter = localFont({
  variable: "--font-inter",
  display: "swap",
  src: "./fonts/inter-latin-wght-normal.woff2",
  weight: "100 900",
});

const dmMono = localFont({
  variable: "--font-dm-mono",
  display: "swap",
  src: [
    { path: "./fonts/dm-mono-latin-400-normal.woff2", weight: "400", style: "normal" },
    { path: "./fonts/dm-mono-latin-500-normal.woff2", weight: "500", style: "normal" },
  ],
});

export const metadata: Metadata = {
  title: "Kusum Normoyle",
  description:
    "Kusum Normoyle is an Australian Noise musician and contemporary artist working in performance, video, installation and recording.",
};

export default async function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const fontStyles = await getFontStyles();
  const fontCss = buildFontStylesCss(fontStyles);

  return (
    <html
      lang="en-AU"
      className={`${inter.variable} ${dmMono.variable} h-full`}
    >
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
          rel="preconnect"
          href="https://fonts.gstatic.com"
          crossOrigin="anonymous"
        />
        <link
          rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        />
        <style
          id="feedingback-font-styles"
          dangerouslySetInnerHTML={{ __html: fontCss }}
        />
      </head>
      <body className="min-h-full bg-background text-foreground">
        <AppProviders>{children}</AppProviders>
      </body>
    </html>
  );
}
