/**
 * Typed client for the Feedingback headless WordPress REST API.
 *
 * The WordPress backend exposes a custom `portfolio` post type plus
 * `portfolio_category` / `portfolio_tag` taxonomies and a `_year` meta field,
 * all registered with `show_in_rest => true`.
 */

import { siteConfig } from "@/lib/site";

const API_URL = process.env.WORDPRESS_API_URL ?? "http://localhost:8080/wp-json";

// ---- Raw REST shapes -------------------------------------------------------

interface WPRendered {
  rendered: string;
}

interface WPTerm {
  id: number;
  name: string;
  slug: string;
  taxonomy: string;
}

interface WPMedia {
  source_url: string;
  alt_text: string;
}

interface RawGalleryItem {
  type?: string;
  url?: string;
  value?: string;
  caption?: string;
}

interface RawPortfolioMedia {
  url?: string;
  alt?: string;
  type?: string;
  embedUrl?: string;
  width?: number;
  height?: number;
}

interface RawPortfolio {
  id: number;
  slug: string;
  title: WPRendered;
  content: WPRendered;
  excerpt: WPRendered;
  year?: string;
  gallery?: RawGalleryItem[];
  hero?: RawPortfolioMedia | null;
  thumbnail?: RawPortfolioMedia | null;
  meta?: Record<string, unknown>;
  _embedded?: {
    "wp:featuredmedia"?: WPMedia[];
    "wp:term"?: WPTerm[][];
  };
}

// ---- Clean app-facing shapes ----------------------------------------------

export interface Term {
  name: string;
  slug: string;
}

export interface ProjectGalleryItem {
  type: "image" | "video" | "embed";
  url: string;
  caption: string;
}

export interface ProjectImage {
  url: string;
  alt: string;
}

export type ProjectHero =
  | { type: "image"; url: string; alt: string }
  | {
      type: "vimeo";
      url: string;
      embedUrl: string;
      alt: string;
      width?: number;
      height?: number;
    };

export interface Project {
  id: number;
  slug: string;
  title: string;
  year: string | null;
  categories: Term[];
  tags: Term[];
  /** Tile image on the homepage grid. */
  image: ProjectImage | null;
}

export interface ProjectDetail extends Project {
  content: string;
  gallery: ProjectGalleryItem[];
  /** Main media on the project page (image or Vimeo). */
  hero: ProjectHero | null;
}

// ---- Helpers ---------------------------------------------------------------

/** Decode the handful of HTML entities WordPress emits in `rendered` strings. */
function decodeEntities(input: string): string {
  return input
    .replace(/&amp;/g, "&")
    .replace(/&#8217;/g, "\u2019")
    .replace(/&#8216;/g, "\u2018")
    .replace(/&#8220;/g, "\u201C")
    .replace(/&#8221;/g, "\u201D")
    .replace(/&#8211;/g, "\u2013")
    .replace(/&#8212;/g, "\u2014")
    .replace(/&hellip;/g, "\u2026")
    .replace(/&nbsp;/g, " ")
    .replace(/&lt;/g, "<")
    .replace(/&gt;/g, ">")
    .replace(/&quot;/g, '"')
    .replace(/&#039;/g, "'")
    .trim();
}

function readYear(raw: RawPortfolio): string | null {
  const value = raw.year ?? raw.meta?._year ?? raw.meta?.year;
  if (value === undefined || value === null || value === "") return null;
  return String(value);
}

function mapGallery(raw: RawPortfolio): ProjectGalleryItem[] {
  const items = raw.gallery ?? [];
  const mapped: ProjectGalleryItem[] = [];

  for (const item of items) {
    const url = item.url ?? item.value ?? "";
    if (!url) continue;
    const type = item.type === "video" || item.type === "embed" ? item.type : "image";
    mapped.push({
      type,
      url,
      caption: decodeEntities(item.caption ?? ""),
    });
  }

  return mapped;
}

function mapProjectImage(raw: RawPortfolio): ProjectImage | null {
  if (raw.thumbnail?.url) {
    return {
      url: raw.thumbnail.url,
      alt: decodeEntities(raw.thumbnail.alt ?? ""),
    };
  }

  const media = raw._embedded?.["wp:featuredmedia"]?.[0];
  return media?.source_url
    ? { url: media.source_url, alt: decodeEntities(media.alt_text || "") }
    : null;
}

function mapProjectHero(raw: RawPortfolio): ProjectHero | null {
  if (raw.hero?.type === "vimeo" && raw.hero.embedUrl) {
    const width =
      typeof raw.hero.width === "number" && raw.hero.width > 0
        ? raw.hero.width
        : undefined;
    const height =
      typeof raw.hero.height === "number" && raw.hero.height > 0
        ? raw.hero.height
        : undefined;

    return {
      type: "vimeo",
      url: raw.hero.url ?? raw.hero.embedUrl,
      embedUrl: raw.hero.embedUrl,
      alt: decodeEntities(raw.hero.alt ?? raw.title?.rendered ?? ""),
      width,
      height,
    };
  }

  if (raw.hero?.type === "image" && raw.hero.url) {
    return {
      type: "image",
      url: raw.hero.url,
      alt: decodeEntities(raw.hero.alt ?? ""),
    };
  }

  const media = raw._embedded?.["wp:featuredmedia"]?.[0];
  return media?.source_url
    ? {
        type: "image",
        url: media.source_url,
        alt: decodeEntities(media.alt_text || ""),
      }
    : null;
}

function mapProject(raw: RawPortfolio): Project {
  const terms = raw._embedded?.["wp:term"]?.flat() ?? [];

  return {
    id: raw.id,
    slug: raw.slug,
    title: decodeEntities(raw.title?.rendered ?? ""),
    year: readYear(raw),
    categories: terms
      .filter((t) => t.taxonomy === "portfolio_category")
      .map((t) => ({ name: decodeEntities(t.name), slug: t.slug })),
    tags: terms
      .filter((t) => t.taxonomy === "portfolio_tag")
      .map((t) => ({ name: decodeEntities(t.name), slug: t.slug })),
    image: mapProjectImage(raw),
  };
}

function mapProjectDetail(raw: RawPortfolio): ProjectDetail {
  return {
    ...mapProject(raw),
    content: raw.content?.rendered ?? "",
    gallery: mapGallery(raw),
    hero: mapProjectHero(raw),
  };
}

async function wpFetch<T>(path: string): Promise<T | null> {
  const url = `${API_URL}${path}`;
  try {
    const res = await fetch(url, { next: { revalidate: 60, tags: ["wordpress"] } });
    if (!res.ok) {
      console.error(`WordPress API ${res.status} for ${url}`);
      return null;
    }
    return (await res.json()) as T;
  } catch (err) {
    console.error(`WordPress API request failed for ${url}:`, err);
    return null;
  }
}

// ---- Public API ------------------------------------------------------------

const PORTFOLIO_QUERY =
  "/wp/v2/portfolio?_embed&per_page=100&orderby=menu_order&order=asc";

export async function getProjects(): Promise<Project[]> {
  const data = await wpFetch<RawPortfolio[]>(PORTFOLIO_QUERY);
  if (!data) return [];
  return data.map(mapProject);
}

export async function getProjectBySlug(
  slug: string,
): Promise<ProjectDetail | null> {
  const data = await wpFetch<RawPortfolio[]>(
    `${PORTFOLIO_QUERY}&slug=${encodeURIComponent(slug)}`,
  );
  if (!data?.length) return null;
  return mapProjectDetail(data[0]);
}

export async function getProjectSlugs(): Promise<string[]> {
  const projects = await getProjects();
  return projects.map((p) => p.slug);
}

export async function getCategories(): Promise<Term[]> {
  const data = await wpFetch<WPTerm[]>(
    "/wp/v2/portfolio_category?per_page=100&orderby=name&order=asc&hide_empty=false",
  );
  if (!data) return [];
  return data.map((t) => ({ name: decodeEntities(t.name), slug: t.slug }));
}

export interface PressPublication {
  title: string;
  url: string;
  image: { url: string; alt: string };
}

export interface FooterNavLink {
  label: string;
  href: string;
}

export interface PressFooterData {
  publications: PressPublication[];
  panelHeading: string;
  artistCvUrl: string;
  professionalCvUrl: string;
  artistCvLabel: string;
  professionalCvLabel: string;
  pressKitAvailable: boolean;
  footerLinks: FooterNavLink[];
  mailingList: {
    intro: string;
    buttonLabel: string;
  };
}

const defaultPressFooter: PressFooterData = {
  publications: [],
  panelHeading: "Press kit and CV",
  artistCvUrl: "",
  professionalCvUrl: "",
  artistCvLabel: "Artist CV",
  professionalCvLabel: "Professional CV",
  pressKitAvailable: false,
  footerLinks: [],
  mailingList: {
    intro:
      "To find out about upcoming events and performances, join the mailing list below.",
    buttonLabel: "Subscribe",
  },
};

export async function getPressFooter(): Promise<PressFooterData> {
  const data = await wpFetch<PressFooterData>("/feedingback/v1/press-footer");
  if (!data) return defaultPressFooter;
  return {
    ...defaultPressFooter,
    ...data,
    mailingList: { ...defaultPressFooter.mailingList, ...data.mailingList },
  };
}

// ---- Biography page --------------------------------------------------------

interface WPPage {
  slug: string;
  title: WPRendered;
  content: WPRendered;
  _embedded?: {
    "wp:featuredmedia"?: WPMedia[];
  };
}

export interface BiographyHeroImage {
  url: string;
  alt: string;
  width: number;
  height: number;
}

export interface BiographyPageData {
  html: string;
  heroImage: BiographyHeroImage;
}

function defaultBiographyHero(): BiographyHeroImage {
  const { src, alt, width, height } = siteConfig.biographyHero;
  return { url: src, alt, width, height };
}

function escapeHtml(text: string): string {
  return text
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function buildFallbackBiographyHtml(): string {
  const paragraphs = siteConfig.biography
    .map((text) => `<p>${escapeHtml(text)}</p>`)
    .join("");
  const [hviske, hardHat] = siteConfig.collaborations;
  const collab = `<p>She has on-going collaborative music projects with Ivan Lisyak as techno <a href="${hviske.href}">${escapeHtml(hviske.label)}</a> and Peter Blamey in <a href="${hardHat.href}">${escapeHtml(hardHat.label)}</a>.</p>`;
  return paragraphs + collab;
}

export async function getBiographyPage(): Promise<BiographyPageData> {
  const data = await wpFetch<WPPage[]>("/wp/v2/pages?slug=biography&_embed");
  const page = data?.[0];

  if (page) {
    const media = page._embedded?.["wp:featuredmedia"]?.[0];
    return {
      html: page.content.rendered,
      heroImage: media?.source_url
        ? {
            url: media.source_url,
            alt: decodeEntities(media.alt_text || ""),
            width: 1300,
            height: 750,
          }
        : defaultBiographyHero(),
    };
  }

  return {
    html: buildFallbackBiographyHtml(),
    heroImage: defaultBiographyHero(),
  };
}
