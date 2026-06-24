"use client";

import { useState } from "react";
import Image from "next/image";
import type { PressPublication } from "@/lib/wordpress";
import { Icon } from "./Icon";

function PressImage({
  item,
  variant,
}: {
  item: PressPublication;
  variant: "hero" | "thumbnail";
}) {
  const hasTitle = Boolean(item.title?.trim());
  const hasUrl = Boolean(item.url?.trim());
  const isHero = variant === "hero";

  const image = (
    <Image
      src={item.image.url}
      alt={item.image.alt || item.title || "Press publication"}
      width={isHero ? 600 : 280}
      height={isHero ? 280 : 175}
      className={
        isHero
          ? "block h-[280px] w-auto max-w-none object-contain"
          : "block h-[175px] w-auto max-w-none object-contain opacity-20 group-hover/card:opacity-40"
      }
      // Deliver the WordPress press-card image untouched (no Next.js
      // re-compression/format conversion) so its pixel quality is preserved.
      unoptimized
    />
  );

  const inner = (
    <span className="group/card relative block shrink-0">
      {image}
      {hasTitle && (
        <span className="type-caption pointer-events-none absolute inset-x-0 bottom-0 bg-black/75 px-2 py-1.5 text-center text-white opacity-0 group-hover/card:opacity-100">
          {item.title}
        </span>
      )}
    </span>
  );

  if (hasUrl) {
    return (
      <a
        href={item.url}
        target="_blank"
        rel="noopener noreferrer"
        className={`shrink-0 ${isHero ? "hover:opacity-90" : "hover:opacity-30"}`}
        aria-label={hasTitle ? item.title : "Press publication"}
      >
        {inner}
      </a>
    );
  }

  return inner;
}

export function PressPublications({
  items,
}: {
  items: PressPublication[];
}) {
  const [heroIndex, setHeroIndex] = useState(0);
  const count = items.length;
  const canNavigate = count > 1;

  if (count === 0) {
    return (
      <div className="flex flex-1 flex-col">
        <h2 className="type-heading shrink-0 text-white">Press and publications</h2>
        <p className="type-caption mt-6 text-white/50">
          No press items yet. Add them in WordPress under Portfolio → Press cards.
        </p>
      </div>
    );
  }

  const goPrev = () => setHeroIndex((i) => (i - 1 + count) % count);
  const goNext = () => setHeroIndex((i) => (i + 1) % count);

  const hero = items[heroIndex];
  const thumbnails = canNavigate
    ? Array.from({ length: count - 1 }, (_, i) => items[(heroIndex + 1 + i) % count])
    : [];

  return (
    <div className="flex min-h-0 flex-1 flex-col">
      <div className="relative z-20 flex shrink-0 items-center justify-between gap-4">
        <h2 className="type-heading text-white">Press and publications</h2>
        {canNavigate && (
          <div className="flex shrink-0 items-center gap-2 text-white">
            <button
              type="button"
              onClick={goPrev}
              className="flex cursor-pointer items-center transition-colors hover:text-white/70"
              aria-label="Previous press item"
            >
              <Icon name="arrow_left_alt" size={24} />
            </button>
            <button
              type="button"
              onClick={goNext}
              className="flex cursor-pointer items-center transition-colors hover:text-white/70"
              aria-label="Next press item"
            >
              <Icon name="arrow_right_alt" size={24} />
            </button>
          </div>
        )}
      </div>

      <div className="flex min-h-0 flex-1 items-center">
        <div className="press-publications-strip -mr-0 w-full overflow-x-auto lg:-mr-[500px] lg:w-[calc(100%+500px)]">
          <div className="flex w-max items-center gap-6">
            <PressImage key={hero.image.url} item={hero} variant="hero" />
            {thumbnails.map((item) => (
              <PressImage key={item.image.url} item={item} variant="thumbnail" />
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
