import Image from "next/image";
import Link from "next/link";
import type { Project } from "@/lib/wordpress";

export function ProjectCard({
  project,
  onCategoryClick,
}: {
  project: Project;
  onCategoryClick?: (slug: string) => void;
}) {
  return (
    <article className="flex h-full flex-col">
      <Link href={`/project/${project.slug}`} className="group block">
        <div className="relative aspect-[4/3] w-full overflow-hidden bg-zinc-100">
          {project.image ? (
            <Image
              src={project.image.url}
              alt={project.image.alt || project.title}
              fill
              sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 20vw"
              className="object-cover grayscale-0 transition duration-300 group-hover:grayscale group-hover:opacity-[0.55]"
            />
          ) : (
            <div className="absolute inset-0 grid place-items-center text-xs text-muted">
              No image
            </div>
          )}
        </div>
        <h3 className="type-project-title mt-3 text-foreground">
          {project.title}
        </h3>
      </Link>

      {project.year && (
        <p className="type-meta mt-[10px]">{project.year}</p>
      )}

      {/* Categories + divider pinned to the bottom so both bottom-align across the row */}
      <div className="mt-auto flex flex-col">
        {project.categories.length > 0 && (
          <p className="type-category mt-[22px]">
            {project.categories.map((c, i) => (
              <span key={c.slug}>
                {i > 0 && <span aria-hidden="true">{" \u2022 "}</span>}
                {onCategoryClick ? (
                  <button
                    type="button"
                    onClick={() => onCategoryClick(c.slug)}
                    className="cursor-pointer transition-colors hover:text-black hover:underline active:text-black active:underline"
                  >
                    {c.name}
                  </button>
                ) : (
                  <Link
                    href={`/category/${c.slug}`}
                    className="transition-colors hover:text-black hover:underline active:text-black active:underline"
                  >
                    {c.name}
                  </Link>
                )}
              </span>
            ))}
          </p>
        )}
        <div className="mt-3 border-t border-zinc-200" />
      </div>
    </article>
  );
}
