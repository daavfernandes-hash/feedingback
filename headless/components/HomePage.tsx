import { SiteHeader } from "@/components/SiteHeader";
import { Intro } from "@/components/Intro";
import { ProjectsGrid } from "@/components/ProjectsGrid";
import { SiteFooter } from "@/components/SiteFooter";
import {
  getProjects,
  getCategories,
  getPressFooter,
  getHomepageIntro,
} from "@/lib/wordpress";

export async function HomePage() {
  const [projects, categories, press, introHtml] = await Promise.all([
    getProjects(),
    getCategories(),
    getPressFooter(),
    getHomepageIntro(),
  ]);

  return (
    <>
      <SiteHeader activeHref="/" />
      <main className="flex-1">
        <Intro html={introHtml} />
        <ProjectsGrid projects={projects} categories={categories} />
      </main>
      <SiteFooter press={press} activeHref="/" />
    </>
  );
}
