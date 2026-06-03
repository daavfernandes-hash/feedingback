"use client";

import { useEffect } from "react";
import { ContactProvider, useContact } from "./ContactProvider";
import { ContactSidebar } from "./ContactSidebar";
import { PressKitProvider, usePressKit } from "./PressKitProvider";
import { PressKitSidebar } from "./PressKitSidebar";
import { ProjectFiltersProvider } from "./ProjectFiltersProvider";

function SidebarShell({ children }: { children: React.ReactNode }) {
  const { open: contactOpen } = useContact();
  const { open: pressKitOpen } = usePressKit();
  const sidebarOpen = contactOpen || pressKitOpen;

  return (
    <>
      <div
        className={`flex min-h-screen flex-col transition-[margin] duration-300 ease-in-out ${
          sidebarOpen ? "sm:mr-[380px]" : ""
        }`}
      >
        {children}
      </div>
      <ContactSidebar />
      <PressKitSidebar />
    </>
  );
}

function SidebarEscapeHandler() {
  const { open: contactOpen, close: closeContact } = useContact();
  const { open: pressKitOpen, close: closePressKit } = usePressKit();

  useEffect(() => {
    if (!contactOpen && !pressKitOpen) return;
    function onKey(e: KeyboardEvent) {
      if (e.key === "Escape") {
        if (pressKitOpen) closePressKit();
        if (contactOpen) closeContact();
      }
    }
    document.addEventListener("keydown", onKey);
    return () => document.removeEventListener("keydown", onKey);
  }, [contactOpen, pressKitOpen, closeContact, closePressKit]);

  return null;
}

export function AppProviders({ children }: { children: React.ReactNode }) {
  return (
    <ContactProvider>
      <PressKitProvider>
        <ProjectFiltersProvider>
          <SidebarEscapeHandler />
          <SidebarShell>{children}</SidebarShell>
        </ProjectFiltersProvider>
      </PressKitProvider>
    </ContactProvider>
  );
}
