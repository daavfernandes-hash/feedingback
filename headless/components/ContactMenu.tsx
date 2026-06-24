"use client";

import { useContact } from "./ContactProvider";
import { usePressKit } from "./PressKitProvider";

export function ContactMenu({
  active = false,
  variant = "header",
  mobile = false,
  onClick,
}: {
  active?: boolean;
  variant?: "header" | "footer";
  mobile?: boolean;
  onClick?: () => void;
}) {
  const { open, toggle } = useContact();
  const { close: closePressKit } = usePressKit();

  const isActive = open || active;
  const sizing = mobile
    ? "w-full text-left px-4 py-3 text-2xl"
    : "px-3 py-1.5";
  const base = `type-nav cursor-pointer rounded transition-colors ${sizing}`;
  const triggerClassName =
    variant === "footer"
      ? `${base} ${
          isActive
            ? "bg-white/15 text-white"
            : "text-white/90 hover:bg-white/10 hover:text-white"
        }`
      : `${base} ${
          isActive
            ? "bg-zinc-100 text-foreground"
            : "text-foreground hover:bg-zinc-50"
        }`;

  return (
    <button
      type="button"
      onClick={() => {
        closePressKit();
        toggle();
        onClick?.();
      }}
      aria-expanded={open}
      aria-haspopup="dialog"
      className={triggerClassName}
    >
      Contact
    </button>
  );
}
