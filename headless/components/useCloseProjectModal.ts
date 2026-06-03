"use client";

import { useCallback } from "react";
import { useRouter } from "next/navigation";

/** Dismiss the project modal and return to the homepage. */
export function useCloseProjectModal() {
  const router = useRouter();

  return useCallback(() => {
    router.push("/", { scroll: false });
  }, [router]);
}
