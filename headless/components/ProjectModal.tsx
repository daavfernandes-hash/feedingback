"use client";

import { useCallback, useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import { useRouter } from "next/navigation";
import type { Project, ProjectDetail } from "@/lib/wordpress";
import { Icon } from "./Icon";
import { ProjectGallery } from "./ProjectGallery";
import { useProjectFilters } from "./ProjectFiltersProvider";
import { useCloseProjectModal } from "./useCloseProjectModal";

const categoryButtonClass =
  "cursor-pointer transition-colors hover:text-black hover:underline active:text-black active:underline";

const projectNavControlClass =
  "inline-flex h-6 w-6 shrink-0 items-center justify-center transition-colors hover:text-muted";

export function ProjectModal({
  project,
  projects,
}: {
  project: ProjectDetail;
  projects: Project[];
}) {
  const router = useRouter();
  const index = projects.findIndex((p) => p.slug === project.slug);
  const hasPrev = index > 0;
  const hasNext = index >= 0 && index < projects.length - 1;
  const prevSlug = hasPrev ? projects[index - 1].slug : null;
  const nextSlug = hasNext ? projects[index + 1].slug : null;
  const { toggleCategory } = useProjectFilters();
  const closeProject = useCloseProjectModal();

  const handleCategoryClick = useCallback(
    (slug: string) => {
      toggleCategory(slug);
      closeProject();
    },
    [toggleCategory, closeProject],
  );

  useEffect(() => {
    const prev = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    return () => {
      document.body.style.overflow = prev;
    };
  }, []);

  useEffect(() => {
    function onKey(e: KeyboardEvent) {
      if (e.key === "Escape") closeProject();
      if (e.key === "ArrowLeft" && prevSlug) router.push(`/project/${prevSlug}`);
      if (e.key === "ArrowRight" && nextSlug) router.push(`/project/${nextSlug}`);
    }
    document.addEventListener("keydown", onKey);
    return () => document.removeEventListener("keydown", onKey);
  }, [closeProject, prevSlug, nextSlug, router]);

  return (
    <div className="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto">
      <button
        type="button"
        className="fixed inset-0 bg-black/75"
        aria-label="Close project"
        onClick={closeProject}
      />

      <article
        role="dialog"
        aria-modal="true"
        aria-labelledby="project-modal-title"
        onClick={(e) => e.stopPropagation()}
        className="pointer-events-auto relative z-10 my-6 w-full max-w-[min(100%,56rem)] bg-white py-6 shadow-xl sm:my-10 sm:py-8 md:py-10"
      >
        <div className="px-5 sm:px-8 md:px-10">
          <header className="relative z-20 flex items-start justify-between gap-6">
            <div className="min-w-0 flex-1">
              <Link
                href="/"
                className="type-label transition-colors hover:text-foreground"
              >
                Projects
              </Link>
              <h1
                id="project-modal-title"
                className="type-heading mt-6 max-w-[42rem] text-[1.25rem] font-normal leading-snug sm:text-[1.5rem]"
              >
                {project.title}
              </h1>
            </div>

            <div className="shrink-0 text-right text-foreground">
              <div className="mb-4 inline-flex translate-x-[10px] items-center justify-end">
                {hasPrev ? (
                  <Link
                    href={`/project/${prevSlug}`}
                    className={projectNavControlClass}
                    aria-label="Previous project"
                  >
                    <Icon name="chevron_left" size={24} />
                  </Link>
                ) : (
                  <span
                    className={`${projectNavControlClass} text-zinc-300`}
                    aria-hidden
                  >
                    <Icon name="chevron_left" size={24} />
                  </span>
                )}
                <button
                  type="button"
                  onClick={(e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    closeProject();
                  }}
                  className={`${projectNavControlClass} cursor-pointer text-foreground`}
                  aria-label="Close project"
                >
                  <Icon name="close" size={24} />
                </button>
                {hasNext ? (
                  <Link
                    href={`/project/${nextSlug}`}
                    className={projectNavControlClass}
                    aria-label="Next project"
                  >
                    <Icon name="chevron_right" size={24} />
                  </Link>
                ) : (
                  <span
                    className={`${projectNavControlClass} text-zinc-300`}
                    aria-hidden
                  >
                    <Icon name="chevron_right" size={24} />
                  </span>
                )}
              </div>
              {project.year ? (
                <p className="type-meta tabular-nums">{project.year}</p>
              ) : null}
            </div>
          </header>
        </div>

        {project.hero?.type === "vimeo" && (
          <div
            className="relative mt-8 w-full overflow-hidden"
            style={{
              aspectRatio:
                project.hero.width && project.hero.height
                  ? `${project.hero.width} / ${project.hero.height}`
                  : "16 / 9",
            }}
          >
            <iframe
              src={project.hero.embedUrl}
              title={project.hero.alt || project.title}
              className="absolute inset-0 h-full w-full border-0"
              allow="autoplay; fullscreen; picture-in-picture"
              allowFullScreen
            />
          </div>
        )}
        {project.hero?.type === "image" && (
          <div className="relative mt-8 w-full overflow-hidden bg-zinc-100">
            <Image
              src={project.hero.url}
              alt={project.hero.alt || project.title}
              width={0}
              height={0}
              priority
              sizes="(max-width: 896px) 100vw, 896px"
              className="h-auto w-full"
              style={{ width: "100%", height: "auto" }}
              unoptimized={project.hero.url.includes("localhost")}
            />
          </div>
        )}

        <div className="px-[115px]">
        {project.content && (
          <div
            className="project-modal-content mt-8"
            dangerouslySetInnerHTML={{ __html: project.content }}
          />
        )}

        {(project.categories.length > 0 || project.tags.length > 0) && (
          <p className="type-category mt-8">
            {project.categories.map((c, i) => (
              <span key={c.slug}>
                {i > 0 && <span aria-hidden="true">{" \u2022 "}</span>}
                <button
                  type="button"
                  onClick={(e) => {
                    e.stopPropagation();
                    handleCategoryClick(c.slug);
                  }}
                  className={categoryButtonClass}
                >
                  {c.name}
                </button>
              </span>
            ))}
            {project.categories.length > 0 && project.tags.length > 0 && (
              <span aria-hidden="true">{" \u2022 "}</span>
            )}
            {project.tags.map((t, i) => (
              <span key={t.slug}>
                {i > 0 && <span aria-hidden="true">{" \u2022 "}</span>}
                <span>{t.name}</span>
              </span>
            ))}
          </p>
        )}
        </div>

        <ProjectGallery items={project.gallery} />
      </article>
    </div>
  );
}
