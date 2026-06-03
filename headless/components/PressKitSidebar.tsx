"use client";

import { useEffect, useState } from "react";
import { usePressKit } from "./PressKitProvider";
import { Icon } from "./Icon";

const WP_ORIGIN =
  process.env.NEXT_PUBLIC_WORDPRESS_URL ?? "http://localhost:8080";

type PressKitItem = {
  id: number;
  url: string;
  alt: string;
  filename: string;
};

export function PressKitSidebar() {
  const { open, close } = usePressKit();
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [items, setItems] = useState<PressKitItem[] | null>(null);

  function handleClose() {
    close();
    setError(null);
    setItems(null);
  }

  useEffect(() => {
    if (!open) return;

    let cancelled = false;

    async function loadPressKit() {
      setLoading(true);
      setError(null);
      setItems(null);

      try {
        const res = await fetch(
          `${WP_ORIGIN}/wp-json/feedingback/v1/press-kit`,
        );
        const data = (await res.json()) as {
          items?: PressKitItem[];
          message?: string;
        };

        if (cancelled) return;

        if (!res.ok) {
          throw new Error(data.message ?? "Could not load press kit.");
        }

        if (!data.items?.length) {
          throw new Error("The press kit has no images to show.");
        }

        setItems(data.items);
      } catch (err) {
        if (cancelled) return;
        setItems(null);
        setError(
          err instanceof Error ? err.message : "Could not load press kit.",
        );
      } finally {
        if (!cancelled) setLoading(false);
      }
    }

    loadPressKit();

    return () => {
      cancelled = true;
    };
  }, [open]);

  async function handleDownloadImage(item: PressKitItem) {
    try {
      const res = await fetch(item.url);
      if (!res.ok) throw new Error("Download failed.");
      const blob = await res.blob();
      const url = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = item.filename;
      link.click();
      URL.revokeObjectURL(url);
    } catch {
      window.open(item.url, "_blank", "noopener,noreferrer");
    }
  }

  return (
    <aside
      role="dialog"
      aria-label="Press kit"
      aria-hidden={!open}
      className={`fixed right-0 top-0 z-40 flex h-screen w-full flex-col bg-zinc-100 transition-transform duration-300 ease-in-out sm:w-[380px] ${
        open ? "translate-x-0" : "pointer-events-none translate-x-full"
      }`}
    >
      <div className="flex items-center justify-between px-5 py-4">
        <h2 className="type-heading">Press kit</h2>
        <button
          type="button"
          onClick={handleClose}
          aria-label="Close press kit panel"
          className="flex cursor-pointer items-center text-foreground transition-colors hover:text-muted"
        >
          <Icon name="close" size={24} />
        </button>
      </div>

      <div className="flex-1 overflow-y-auto px-5 py-5">
        {loading ? (
          <p className="type-caption text-muted">Loading…</p>
        ) : items ? (
          <div className="flex flex-col gap-5">
            {error ? (
              <p className="type-caption text-red-600" role="alert">
                {error}
              </p>
            ) : null}

            <ul className="flex flex-col gap-5">
              {items.map((item) => (
                <li key={item.id} className="flex flex-col gap-2">
                  {/* eslint-disable-next-line @next/next/no-img-element */}
                  <img
                    src={item.url}
                    alt={item.alt || item.filename}
                    className="w-full bg-white"
                  />
                  <button
                    type="button"
                    onClick={() => handleDownloadImage(item)}
                    className="type-nav inline-flex w-fit cursor-pointer items-center gap-1.5 text-foreground underline-offset-2 transition-colors hover:underline"
                  >
                    Download
                    <Icon name="download" size={14} />
                  </button>
                </li>
              ))}
            </ul>
          </div>
        ) : (
          <div className="flex flex-col gap-3">
            {error ? (
              <p className="type-caption text-red-600" role="alert">
                {error}
              </p>
            ) : null}
          </div>
        )}
      </div>
    </aside>
  );
}
