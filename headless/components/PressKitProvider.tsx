"use client";

import {
  createContext,
  useCallback,
  useContext,
  useState,
} from "react";

type PressKitContextValue = {
  open: boolean;
  available: boolean;
  setAvailable: (available: boolean) => void;
  openPanel: () => void;
  close: () => void;
  toggle: () => void;
};

const PressKitContext = createContext<PressKitContextValue | null>(null);

export function usePressKit() {
  const ctx = useContext(PressKitContext);
  if (!ctx) {
    throw new Error("usePressKit must be used within a PressKitProvider");
  }
  return ctx;
}

export function PressKitProvider({ children }: { children: React.ReactNode }) {
  const [open, setOpen] = useState(false);
  const [available, setAvailable] = useState(false);

  const close = useCallback(() => setOpen(false), []);
  const openPanel = useCallback(() => setOpen(true), []);
  const toggle = useCallback(() => setOpen((v) => !v), []);

  return (
    <PressKitContext.Provider
      value={{ open, available, setAvailable, openPanel, close, toggle }}
    >
      {children}
    </PressKitContext.Provider>
  );
}
