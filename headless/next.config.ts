import type { NextConfig } from "next";
import path from "path";
import { fileURLToPath } from "url";

const appRoot = path.dirname(fileURLToPath(import.meta.url));
const wpUrl = process.env.NEXT_PUBLIC_WORDPRESS_URL ?? "http://localhost:8080";
const { protocol, hostname, port } = new URL(wpUrl);

const nextConfig: NextConfig = {
  turbopack: {
    root: appRoot,
  },
  experimental: {
    // Next 16 enables Turbopack's persistent dev filesystem cache by default
    // (turbopackFileSystemCacheForDev). On this project it stalls the dev server
    // for minutes while "writing to filesystem cache", making it unresponsive
    // (requests time out). Opt out to keep `next dev` responsive.
    turbopackFileSystemCacheForDev: false,
  },
  images: {
    // WordPress runs on localhost in dev; Next 16 blocks optimizing images that
    // resolve to private/loopback IPs (SSRF protection) unless explicitly allowed.
    // Scoped to development only — never enable on a public production network.
    dangerouslyAllowLocalIP: process.env.NODE_ENV !== "production",
    remotePatterns: [
      {
        protocol: protocol.replace(":", "") as "http" | "https",
        hostname,
        port: port || undefined,
        pathname: "/wp-content/uploads/**",
      },
    ],
  },
};

export default nextConfig;
