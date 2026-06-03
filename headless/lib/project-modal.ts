import { notFound } from "next/navigation";
import {
  getProjectBySlug,
  getProjects,
  type Project,
  type ProjectDetail,
} from "@/lib/wordpress";

export async function loadProjectModal(
  slug: string,
): Promise<{ project: ProjectDetail; projects: Project[] }> {
  const [project, projects] = await Promise.all([
    getProjectBySlug(slug),
    getProjects(),
  ]);

  if (!project) {
    notFound();
  }

  return { project, projects };
}
