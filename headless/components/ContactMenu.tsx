"use client";

import { useContact } from "./ContactProvider";
import { usePressKit } from "./PressKitProvider";

export function ContactMenu({ active = false }: { active?: boolean }) {
  const { open, toggle } = useContact();
  const { close: closePressKit } = usePressKit();

  const triggerClassName = `type-nav cursor-pointer rounded px-3 py-1.5 transition-colors ${
    open || active
      ? "bg-zinc-100 text-foreground"
      : "text-foreground hover:bg-zinc-50"
  }`;

  return (
    <button
      type="button"
      onClick={() => {
        closePressKit();
        toggle();
      }}
      aria-expanded={open}
      aria-haspopup="dialog"
      className={triggerClassName}
    >
      Contact
    </button>
  );
}
