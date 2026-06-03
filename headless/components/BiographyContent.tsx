import Image from "next/image";
import type { BiographyPageData } from "@/lib/wordpress";

export function BiographyContent({ html, heroImage }: BiographyPageData) {
  const isLocal = heroImage.url.startsWith("/");

  return (
    <article className="pb-16 pt-8 sm:pt-10">
      <div className="mx-auto -mt-[143px] w-full max-w-[1300px] px-6 sm:px-10">
        <Image
          src={heroImage.url}
          alt={heroImage.alt}
          width={heroImage.width}
          height={heroImage.height}
          sizes="(max-width: 1300px) 100vw, 1300px"
          className="h-auto w-full max-w-full"
          priority
          unoptimized={isLocal || heroImage.url.includes("localhost")}
        />
      </div>

      <div
        className="biography-content mx-auto mt-12 w-full max-w-[850px] px-6 sm:px-10"
        dangerouslySetInnerHTML={{ __html: html }}
      />
    </article>
  );
}
