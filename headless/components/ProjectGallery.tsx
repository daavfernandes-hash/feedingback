"use client";

import { useCallback, useState } from "react";
import Image from "next/image";
import type { ProjectGalleryItem } from "@/lib/wordpress";
import { Icon } from "./Icon";

const galleryHeightClass = "h-[427px]";

const sideFrameClass = `${galleryHeightClass} w-[120px] object-cover`;

export function ProjectGallery({ items }: { items: ProjectGalleryItem[] }) {
  const imageItems = items.filter((item) => item.type === "image" && item.url);
  const [index, setIndex] = useState(0);
  const count = imageItems.length;
  const canNavigate = count > 1;

  const goPrev = useCallback(() => {
    if (count <= 1) return;
    setIndex((i) => (i - 1 + count) % count);
  }, [count]);

  const goNext = useCallback(() => {
    if (count <= 1) return;
    setIndex((i) => (i + 1) % count);
  }, [count]);

  if (count === 0) return null;

  const current = imageItems[index];
  const prev = imageItems[(index - 1 + count) % count];
  const next = imageItems[(index + 1) % count];

  return (
    <div className="mt-10 w-full">
      <h3 className="type-label px-5 sm:px-8 md:px-10">Gallery</h3>
      <div
        className={`mt-4 flex w-full items-center justify-center gap-2 ${canNavigate ? "" : galleryHeightClass}`}
      >
        {canNavigate ? (
          <button
            type="button"
            onClick={goPrev}
            className={`relative shrink-0 cursor-pointer ${galleryHeightClass}`}
            aria-label="Previous image"
          >
            <Image
              src={prev.url}
              alt=""
              width={120}
              height={427}
              className={`${sideFrameClass} opacity-20`}
              unoptimized={prev.url.includes("localhost")}
            />
            <span className="absolute inset-0 z-10 flex items-center justify-center text-foreground">
              <Icon name="chevron_left" size={28} />
            </span>
          </button>
        ) : null}

        <figure className="flex min-w-0 flex-1 flex-col items-center">
          <div
            className={`relative w-full overflow-hidden ${galleryHeightClass}`}
          >
            <div
              className="flex h-full transition-transform duration-300 ease-in-out"
              style={{ transform: `translateX(-${index * 100}%)` }}
            >
              {imageItems.map((item) => (
                <div
                  key={item.url}
                  className="flex h-full w-full shrink-0 items-center justify-center"
                >
                  <Image
                    src={item.url}
                    alt={item.caption || "Gallery image"}
                    width={900}
                    height={427}
                    className="max-h-full max-w-full object-contain"
                    unoptimized={item.url.includes("localhost")}
                  />
                </div>
              ))}
            </div>
          </div>
          {current.caption ? (
            <figcaption className="type-caption mt-2 max-w-[min(100%,28rem)] px-5 text-center text-muted sm:px-8 md:px-10">
              {current.caption}
            </figcaption>
          ) : null}
        </figure>

        {canNavigate ? (
          <button
            type="button"
            onClick={goNext}
            className={`relative shrink-0 cursor-pointer ${galleryHeightClass}`}
            aria-label="Next image"
          >
            <Image
              src={next.url}
              alt=""
              width={120}
              height={427}
              className={`${sideFrameClass} opacity-20`}
              unoptimized={next.url.includes("localhost")}
            />
            <span className="absolute inset-0 z-10 flex items-center justify-center text-foreground">
              <Icon name="chevron_right" size={28} />
            </span>
          </button>
        ) : null}
      </div>
    </div>
  );
}
