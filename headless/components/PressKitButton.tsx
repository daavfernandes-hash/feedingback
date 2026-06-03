"use client";

import { useContact } from "./ContactProvider";
import { Icon } from "./Icon";
import { usePressKit } from "./PressKitProvider";

export function PressKitButton() {
  const { open, toggle, available } = usePressKit();
  const { close: closeContact } = useContact();

  function handleClick() {
    if (!available) return;
    closeContact();
    toggle();
  }

  return (
    <button
      type="button"
      onClick={handleClick}
      disabled={!available}
      aria-expanded={open}
      aria-haspopup="dialog"
      className="type-nav inline-flex cursor-pointer items-center justify-center gap-1.5 border border-white px-4 py-2 text-white transition-colors hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-50"
    >
      Press kit
      <Icon name="folder" size={16} />
    </button>
  );
}
