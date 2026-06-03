import { siteConfig } from "@/lib/site";

export function Intro() {
  return (
    <section className="px-6 pt-8 sm:px-10">
      <p className="type-body-intro max-w-2xl text-foreground">
        {siteConfig.intro}
      </p>
    </section>
  );
}
