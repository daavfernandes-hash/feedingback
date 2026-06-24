"use client";

import { useState, useEffect } from "react";
import Link from "next/link";
import { Logo } from "./Logo";
import { Icon } from "./Icon";
import { ContactMenu } from "./ContactMenu";
import { siteConfig, type NavItem } from "@/lib/site";

function ExternalArrow() {
  return (
    <span
      aria-hidden="true"
      className="material-symbols-outlined leading-none"
      style={{
        fontSize: "1em",
        fontVariationSettings: "'opsz' 20, 'wght' 400, 'GRAD' 0, 'FILL' 0",
      }}
    >
      arrow_outward
    </span>
  );
}

function NavLink({
  item,
  active,
  onClick,
  mobile = false,
}: {
  item: NavItem;
  active: boolean;
  onClick?: () => void;
  mobile?: boolean;
}) {
  const isExternal = item.href.startsWith("http");
  const sizing = mobile
    ? "w-full gap-1 px-4 py-3 text-2xl"
    : "gap-0.5 px-3 py-1.5";
  const className = `type-nav inline-flex items-center rounded transition-colors ${sizing} ${
    active
      ? "bg-zinc-100 text-foreground"
      : "text-foreground hover:bg-zinc-50"
  }`;

  const content = (
    <>
      {item.label}
      {item.label === "Bandcamp" && <ExternalArrow />}
    </>
  );

  if (isExternal) {
    return (
      <a
        href={item.href}
        target="_blank"
        rel="noopener noreferrer"
        className={className}
        onClick={onClick}
      >
        {content}
      </a>
    );
  }

  return (
    <Link href={item.href} className={className} onClick={onClick}>
      {content}
    </Link>
  );
}

export function SiteHeader({ activeHref = "/" }: { activeHref?: string }) {
  const [menuOpen, setMenuOpen] = useState(false);

  // Lock background scroll while the mobile menu overlay is open so the
  // hidden page content underneath can't be scrolled behind it.
  useEffect(() => {
    if (!menuOpen) return;
    const prev = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    return () => {
      document.body.style.overflow = prev;
    };
  }, [menuOpen]);

  // The header does NOT establish its own stacking context, so the logo, menu
  // overlay and toggle layer at the document root: logo (z-10) sits BELOW page
  // hero images (z-20, e.g. the biography image) on every breakpoint, while the
  // mobile menu overlay (z-30) and toggle (z-40) stay on top.
  return (
    <header className="relative px-6 pt-8 sm:px-10">
      <div className="flex items-start justify-between gap-6">
        <Link
          href="/"
          aria-label={siteConfig.name}
          // Behind page hero images normally (z-10), but lifted above the open
          // mobile menu overlay (z-30) so the logo shows inside the menu too.
          className={`relative block text-ink ${menuOpen ? "z-40" : "z-10"}`}
        >
          <Logo className="h-auto w-[240px] max-w-full sm:w-[462px]" />
        </Link>

        {/* Desktop nav */}
        <nav className="hidden flex-wrap items-center justify-end gap-1 sm:flex">
          {siteConfig.nav.map((item) =>
            item.label === "Contact" ? (
              <ContactMenu key={item.label} active={item.href === activeHref} />
            ) : (
              <NavLink
                key={item.label}
                item={item}
                active={item.href === activeHref}
              />
            ),
          )}
        </nav>

        {/* Mobile menu toggle */}
        <button
          type="button"
          onClick={() => setMenuOpen((v) => !v)}
          aria-expanded={menuOpen}
          aria-label={menuOpen ? "Close menu" : "Open menu"}
          className="relative z-40 flex items-center text-foreground transition-colors hover:text-muted sm:hidden"
        >
          <Icon name={menuOpen ? "close" : "menu"} size={28} />
        </button>
      </div>

      {/* Mobile nav — full-screen overlay that hides the page content below
          the site icon and drops the menu items ~1/3 of the way down. */}
      {menuOpen && (
        <nav className="fixed inset-0 z-30 flex flex-col items-start gap-2 bg-white px-6 pt-[33vh] sm:hidden">
          {siteConfig.nav.map((item) =>
            item.label === "Contact" ? (
              <ContactMenu
                key={item.label}
                active={item.href === activeHref}
                mobile
                onClick={() => setMenuOpen(false)}
              />
            ) : (
              <NavLink
                key={item.label}
                item={item}
                active={item.href === activeHref}
                mobile
                onClick={() => setMenuOpen(false)}
              />
            ),
          )}
        </nav>
      )}
    </header>
  );
}
