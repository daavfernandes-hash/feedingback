"use client";

import { useEffect, useMemo, useRef, useState } from "react";
import type { Project, Term } from "@/lib/wordpress";
import { ProjectCard } from "./ProjectCard";
import { useProjectFilters } from "./ProjectFiltersProvider";
import { Icon } from "./Icon";

function CheckboxRow({
  label,
  checked,
  onChange,
}: {
  label: string;
  checked: boolean;
  onChange: () => void;
}) {
  return (
    <label className="type-nav flex cursor-pointer items-center gap-3 text-foreground">
      <input
        type="checkbox"
        checked={checked}
        onChange={onChange}
        className="size-4 shrink-0 accent-black"
      />
      <span className="whitespace-nowrap">{label}</span>
    </label>
  );
}

/** Split a list into columns of at most `size` items each. */
function chunk<T>(arr: T[], size: number): T[][] {
  const out: T[][] = [];
  for (let i = 0; i < arr.length; i += size) out.push(arr.slice(i, i + size));
  return out;
}

const MAX_PER_COLUMN = 6;

export function ProjectsGrid({
  projects,
  categories,
}: {
  projects: Project[];
  categories: Term[];
}) {
  const [open, setOpen] = useState(false);
  const {
    selectedCategories,
    selectedYears,
    activeCount,
    toggleCategory,
    toggleYear,
    reset,
  } = useProjectFilters();
  const containerRef = useRef<HTMLDivElement>(null);
  const columnsRef = useRef<HTMLDivElement>(null);
  const [columnWidth, setColumnWidth] = useState<number | null>(null);

  const years = useMemo(() => {
    const set = new Set<string>();
    for (const p of projects) if (p.year) set.add(p.year);
    return Array.from(set).sort((a, b) => Number(b) - Number(a));
  }, [projects]);

  const filtered = useMemo(() => {
    return projects.filter((p) => {
      const catOk =
        selectedCategories.size === 0 ||
        p.categories.some((c) => selectedCategories.has(c.slug));
      const yearOk =
        selectedYears.size === 0 || (p.year !== null && selectedYears.has(p.year));
      return catOk && yearOk;
    });
  }, [projects, selectedCategories, selectedYears]);

  // Close the panel when clicking outside of it.
  useEffect(() => {
    if (!open) return;
    function onClick(e: MouseEvent) {
      if (
        containerRef.current &&
        !containerRef.current.contains(e.target as Node)
      ) {
        setOpen(false);
      }
    }
    document.addEventListener("mousedown", onClick);
    return () => document.removeEventListener("mousedown", onClick);
  }, [open]);

  // Size every filter column to the widest column's natural content width.
  useEffect(() => {
    if (!open) {
      setColumnWidth(null);
      return;
    }
    const container = columnsRef.current;
    if (!container) return;
    const cols = Array.from(container.children) as HTMLElement[];
    if (cols.length === 0) return;
    let max = 0;
    for (const col of cols) {
      const prev = col.style.minWidth;
      col.style.minWidth = "0px";
      max = Math.max(max, col.offsetWidth);
      col.style.minWidth = prev;
    }
    setColumnWidth(max);
  }, [open, categories, years]);

  return (
    <section className="px-6 pt-10 sm:px-10">
      <h2 className="type-label">Projects</h2>

      <div ref={containerRef} className="relative mt-4 w-full max-w-[271px]">
        {/* Collapsed bar — the whole bar toggles the panel */}
        <div
          role="button"
          tabIndex={0}
          aria-expanded={open}
          aria-label={open ? "Close filters" : "Open filters"}
          onClick={() => setOpen((v) => !v)}
          onKeyDown={(e) => {
            if (e.key === "Enter" || e.key === " ") {
              e.preventDefault();
              setOpen((v) => !v);
            }
          }}
          className={`flex cursor-pointer items-center justify-between bg-zinc-100 px-4 py-2.5 select-none ${
            activeCount > 0
              ? "rounded-[3px] [outline:1px_solid_#000] [outline-offset:1px]"
              : ""
          }`}
        >
          <span className="type-nav text-foreground">Filter by</span>

          <div className="flex items-center gap-2.5 text-foreground">
            {activeCount > 0 && (
              <span className="inline-flex min-w-[20px] items-center justify-center rounded-sm bg-ink px-1 font-mono text-xs leading-5 text-white">
                {activeCount}
              </span>
            )}
            {activeCount > 0 && (
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  reset();
                }}
                aria-label="Reset filters"
                className="flex items-center text-foreground transition-colors hover:text-muted"
              >
                <Icon name="undo" size={24} />
              </button>
            )}
            <span aria-hidden="true" className="flex items-center">
              <Icon name={open ? "close" : "filter_list"} size={24} />
            </span>
          </div>
        </div>

        {/* Open panel */}
        {open && (
          <div className="absolute left-0 top-full z-10 w-fit max-w-[calc(100vw-3rem)] bg-zinc-100 p-[10px]">
            {categories.length === 0 && years.length === 0 ? (
              <p className="type-caption text-muted">No filters yet</p>
            ) : (
              <div ref={columnsRef} className="flex gap-x-8">
                {chunk(categories, MAX_PER_COLUMN).map((col, i) => (
                  <div
                    key={`cat-col-${i}`}
                    style={columnWidth ? { minWidth: columnWidth } : undefined}
                    className="flex w-fit flex-col gap-3.5 p-[10px]"
                  >
                    {col.map((c) => (
                      <CheckboxRow
                        key={c.slug}
                        label={c.name}
                        checked={selectedCategories.has(c.slug)}
                        onChange={() => toggleCategory(c.slug)}
                      />
                    ))}
                  </div>
                ))}
                {chunk(years, MAX_PER_COLUMN).map((col, i) => (
                  <div
                    key={`year-col-${i}`}
                    style={columnWidth ? { minWidth: columnWidth } : undefined}
                    className="flex w-fit flex-col gap-3.5 p-[10px]"
                  >
                    {col.map((y) => (
                      <CheckboxRow
                        key={y}
                        label={y}
                        checked={selectedYears.has(y)}
                        onChange={() => toggleYear(y)}
                      />
                    ))}
                  </div>
                ))}
              </div>
            )}
          </div>
        )}
      </div>

      {filtered.length > 0 ? (
        <div className="mt-8 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
          {filtered.map((project) => (
            <ProjectCard
              key={project.id}
              project={project}
              onCategoryClick={toggleCategory}
            />
          ))}
        </div>
      ) : (
        <p className="type-body mt-8 text-muted">
          {projects.length === 0
            ? "No projects yet. Add one in WordPress under Portfolio \u2192 Add New, and it will appear here automatically."
            : "No projects match the selected filters."}
        </p>
      )}
    </section>
  );
}
