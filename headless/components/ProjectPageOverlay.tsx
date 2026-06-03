"use client";

import type { Project, ProjectDetail } from "@/lib/wordpress";
import { ProjectModal } from "./ProjectModal";

/**
 * Client shell for /project/[slug] — ensures modal close navigation runs on the client.
 */
export function ProjectPageOverlay({
  project,
  projects,
}: {
  project: ProjectDetail;
  projects: Project[];
}) {
  return <ProjectModal project={project} projects={projects} />;
}
