"use client";

import {
  createContext,
  useCallback,
  useContext,
  useState,
} from "react";

type ContactContextValue = {
  open: boolean;
  toggle: () => void;
  close: () => void;
};

const ContactContext = createContext<ContactContextValue | null>(null);

export function useContact() {
  const ctx = useContext(ContactContext);
  if (!ctx) {
    throw new Error("useContact must be used within a ContactProvider");
  }
  return ctx;
}

export function ContactProvider({ children }: { children: React.ReactNode }) {
  const [open, setOpen] = useState(false);

  const toggle = useCallback(() => setOpen((v) => !v), []);
  const close = useCallback(() => setOpen(false), []);

  return (
    <ContactContext.Provider value={{ open, toggle, close }}>
      {children}
    </ContactContext.Provider>
  );
}
