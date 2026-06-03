import type { Metadata } from "next";
import { HomePage } from "@/components/HomePage";
import { ProjectPageOverlay } from "@/components/ProjectPageOverlay";
import { loadProjectModal } from "@/lib/project-modal";
import { getProjectBySlug, getProjectSlugs } from "@/lib/wordpress";

type PageProps = {
  params: Promise<{ slug: string }>;
};

export async function generateStaticParams() {
  const slugs = await getProjectSlugs();
  return slugs.map((slug) => ({ slug }));
}

export async function generateMetadata({ params }: PageProps): Promise<Metadata> {
  const { slug } = await params;
  const project = await getProjectBySlug(slug);
  if (!project) {
    return { title: "Project not found" };
  }
  return {
    title: `${project.title} — Kusum Normoyle`,
    description: project.title,
  };
}

/** Direct / shared link — homepage beneath the modal blanket. */
export default async function ProjectPage({ params }: PageProps) {
  const { slug } = await params;
  const { project, projects } = await loadProjectModal(slug);

  return (
    <>
      <HomePage />
      <ProjectPageOverlay project={project} projects={projects} />
    </>
  );
}
