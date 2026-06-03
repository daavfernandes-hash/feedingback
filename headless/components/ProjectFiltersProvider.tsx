"use client";

import {
  createContext,
  useCallback,
  useContext,
  useMemo,
  useState,
  type ReactNode,
} from "react";

function toggleInSet(set: Set<string>, value: string): Set<string> {
  const next = new Set(set);
  if (next.has(value)) next.delete(value);
  else next.add(value);
  return next;
}

type ProjectFiltersContextValue = {
  selectedCategories: Set<string>;
  selectedYears: Set<string>;
  activeCount: number;
  toggleCategory: (slug: string) => void;
  toggleYear: (slug: string) => void;
  reset: () => void;
};

const ProjectFiltersContext = createContext<ProjectFiltersContextValue | null>(
  null,
);

export function ProjectFiltersProvider({ children }: { children: ReactNode }) {
  const [selectedCategories, setSelectedCategories] = useState<Set<string>>(
    new Set(),
  );
  const [selectedYears, setSelectedYears] = useState<Set<string>>(new Set());

  const toggleCategory = useCallback((slug: string) => {
    setSelectedCategories((prev) => toggleInSet(prev, slug));
  }, []);

  const toggleYear = useCallback((slug: string) => {
    setSelectedYears((prev) => toggleInSet(prev, slug));
  }, []);

  const reset = useCallback(() => {
    setSelectedCategories(new Set());
    setSelectedYears(new Set());
  }, []);

  const activeCount = selectedCategories.size + selectedYears.size;

  const value = useMemo(
    () => ({
      selectedCategories,
      selectedYears,
      activeCount,
      toggleCategory,
      toggleYear,
      reset,
    }),
    [
      selectedCategories,
      selectedYears,
      activeCount,
      toggleCategory,
      toggleYear,
      reset,
    ],
  );

  return (
    <ProjectFiltersContext.Provider value={value}>
      {children}
    </ProjectFiltersContext.Provider>
  );
}

export function useProjectFilters() {
  const ctx = useContext(ProjectFiltersContext);
  if (!ctx) {
    throw new Error("useProjectFilters must be used within ProjectFiltersProvider");
  }
  return ctx;
}
