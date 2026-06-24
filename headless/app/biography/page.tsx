import type { Metadata } from "next";
import { BiographyContent } from "@/components/BiographyContent";
import { SiteHeader } from "@/components/SiteHeader";
import { SiteFooter } from "@/components/SiteFooter";
import { getBiographyPage, getPressFooter } from "@/lib/wordpress";

export const metadata: Metadata = {
  title: "Biography — Kusum Normoyle",
  description:
    "Kusum Normoyle is an Australian Noise musician and contemporary artist working in performance, video, installation and recording.",
};

export default async function BiographyPage() {
  const [press, biography] = await Promise.all([
    getPressFooter(),
    getBiographyPage(),
  ]);

  return (
    <div className="flex min-h-screen flex-col">
      <SiteHeader activeHref="/biography" />
      <main className="flex-1" aria-label="Biography">
        <BiographyContent {...biography} />
      </main>
      <SiteFooter press={press} activeHref="/biography" />
    </div>
  );
}
