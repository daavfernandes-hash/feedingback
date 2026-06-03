"use client";

import { useState } from "react";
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
}: {
  item: NavItem;
  active: boolean;
  onClick?: () => void;
}) {
  const isExternal = item.href.startsWith("http");
  const className = `type-nav inline-flex items-center gap-0.5 rounded px-3 py-1.5 transition-colors ${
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

  return (
    <header className="px-6 pt-8 sm:px-10">
      <div className="flex items-start justify-between gap-6">
        <Link href="/" aria-label={siteConfig.name} className="block text-ink">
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
          className="flex items-center text-foreground transition-colors hover:text-muted sm:hidden"
        >
          <Icon name={menuOpen ? "close" : "menu"} size={28} />
        </button>
      </div>

      {/* Mobile nav */}
      {menuOpen && (
        <nav className="mt-4 flex flex-col items-start gap-1 sm:hidden">
          {siteConfig.nav.map((item) =>
            item.label === "Contact" ? (
              <ContactMenu key={item.label} active={item.href === activeHref} />
            ) : (
              <NavLink
                key={item.label}
                item={item}
                active={item.href === activeHref}
                onClick={() => setMenuOpen(false)}
              />
            ),
          )}
        </nav>
      )}
    </header>
  );
}
