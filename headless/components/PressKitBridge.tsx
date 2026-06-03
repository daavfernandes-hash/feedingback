"use client";

import { useEffect } from "react";
import { usePressKit } from "./PressKitProvider";

export function PressKitBridge({ available }: { available: boolean }) {
  const { setAvailable } = usePressKit();

  useEffect(() => {
    setAvailable(available);
  }, [available, setAvailable]);

  return null;
}
