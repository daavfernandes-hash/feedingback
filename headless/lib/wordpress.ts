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

// ---- Homepage intro --------------------------------------------------------

function buildFallbackHomepageIntroHtml(): string {
  return `<p>${escapeHtml(siteConfig.intro)}</p>`;
}

/** Intro copy under the logo — edited in WP under Pages → Homepage. */
export async function getHomepageIntro(): Promise<string> {
  const data = await wpFetch<WPPage[]>("/wp/v2/pages?slug=homepage");
  const html = data?.[0]?.content?.rendered?.trim();
  if (html) return html;
  return buildFallbackHomepageIntroHtml();
}

// ---- Font styles (Appearance → Fonts) --------------------------------------

export type FontFamilyToken = "sans" | "mono" | "system";
export type FontColorToken = "default" | "muted";

export interface FontStyle {
  family: FontFamilyToken;
  size: number;
  sizeMobile: number;
  weight: number;
  lineHeight: string;
  letterSpacing: string;
  color: FontColorToken;
}

export type FontStyleKey =
  | "heading"
  | "label"
  | "nav"
  | "body"
  | "body-intro"
  | "project-title"
  | "meta"
  | "category"
  | "caption"
  | "content";

export type FontStylesMap = Record<FontStyleKey, FontStyle>;

const defaultFontStyles: FontStylesMap = {
  heading: {
    family: "sans",
    size: 18,
    sizeMobile: 16,
    weight: 500,
    lineHeight: "1.4",
    letterSpacing: "",
    color: "default",
  },
  label: {
    family: "sans",
    size: 18,
    sizeMobile: 16,
    weight: 400,
    lineHeight: "1.4",
    letterSpacing: "",
    color: "muted",
  },
  nav: {
    family: "sans",
    size: 14,
    sizeMobile: 14,
    weight: 400,
    lineHeight: "1.4",
    letterSpacing: "",
    color: "default",
  },
  body: {
    family: "sans",
    size: 14,
    sizeMobile: 14,
    weight: 400,
    lineHeight: "24px",
    letterSpacing: "",
    color: "default",
  },
  "body-intro": {
    family: "sans",
    size: 16,
    sizeMobile: 16,
    weight: 400,
    lineHeight: "24px",
    letterSpacing: "",
    color: "default",
  },
  "project-title": {
    family: "sans",
    size: 22,
    sizeMobile: 22,
    weight: 400,
    lineHeight: "22px",
    letterSpacing: "",
    color: "default",
  },
  meta: {
    family: "sans",
    size: 14,
    sizeMobile: 14,
    weight: 400,
    lineHeight: "1.4",
    letterSpacing: "",
    color: "muted",
  },
  category: {
    family: "mono",
    size: 12,
    sizeMobile: 12,
    weight: 400,
    lineHeight: "1.4",
    letterSpacing: "",
    color: "muted",
  },
  caption: {
    family: "sans",
    size: 12,
    sizeMobile: 12,
    weight: 400,
    lineHeight: "1.4",
    letterSpacing: "0.02em",
    color: "default",
  },
  content: {
    family: "sans",
    size: 16,
    sizeMobile: 16,
    weight: 400,
    lineHeight: "1.6",
    letterSpacing: "",
    color: "default",
  },
};

function isFontFamily(value: unknown): value is FontFamilyToken {
  return value === "sans" || value === "mono" || value === "system";
}

function isFontColor(value: unknown): value is FontColorToken {
  return value === "default" || value === "muted";
}

function normalizeFontStyle(
  key: FontStyleKey,
  raw: Partial<FontStyle> | undefined,
): FontStyle {
  const fallback = defaultFontStyles[key];
  if (!raw) return fallback;

  return {
    family: isFontFamily(raw.family) ? raw.family : fallback.family,
    size:
      typeof raw.size === "number" && Number.isFinite(raw.size)
        ? Math.max(8, Math.min(96, Math.round(raw.size)))
        : fallback.size,
    sizeMobile:
      typeof raw.sizeMobile === "number" && Number.isFinite(raw.sizeMobile)
        ? Math.max(8, Math.min(96, Math.round(raw.sizeMobile)))
        : fallback.sizeMobile,
    weight:
      typeof raw.weight === "number" && Number.isFinite(raw.weight)
        ? Math.round(raw.weight)
        : fallback.weight,
    lineHeight:
      typeof raw.lineHeight === "string" && raw.lineHeight.trim()
        ? raw.lineHeight.trim()
        : fallback.lineHeight,
    letterSpacing:
      typeof raw.letterSpacing === "string"
        ? raw.letterSpacing.trim()
        : fallback.letterSpacing,
    color: isFontColor(raw.color) ? raw.color : fallback.color,
  };
}

export async function getFontStyles(): Promise<FontStylesMap> {
  const data = await wpFetch<{ styles?: Partial<Record<FontStyleKey, Partial<FontStyle>>> }>(
    "/feedingback/v1/fonts",
  );
  const styles = data?.styles;
  if (!styles) return defaultFontStyles;

  const keys = Object.keys(defaultFontStyles) as FontStyleKey[];
  const merged = {} as FontStylesMap;
  for (const key of keys) {
    merged[key] = normalizeFontStyle(key, styles[key]);
  }
  return merged;
}

function familyCssValue(family: FontFamilyToken): string {
  if (family === "mono") return "var(--font-mono)";
  if (family === "system") {
    return "system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif";
  }
  return "var(--font-sans)";
}

function colorCssValue(color: FontColorToken): string {
  return color === "muted" ? "var(--color-muted)" : "inherit";
}

/** Build a `:root` CSS block from Appearance → Fonts values. */
export function buildFontStylesCss(styles: FontStylesMap): string {
  const decls: string[] = [];
  const mobileDecls: string[] = [];

  for (const [key, style] of Object.entries(styles) as [
    FontStyleKey,
    FontStyle,
  ][]) {
    const prefix = `--type-${key}`;
    const colorValue =
      key === "content"
        ? style.color === "muted"
          ? "var(--color-muted)"
          : "var(--color-foreground)"
        : colorCssValue(style.color);

    decls.push(`${prefix}-family:${familyCssValue(style.family)}`);
    decls.push(`${prefix}-size:${style.size}px`);
    decls.push(`${prefix}-weight:${style.weight}`);
    decls.push(`${prefix}-line-height:${style.lineHeight}`);
    decls.push(
      `${prefix}-letter-spacing:${style.letterSpacing || "normal"}`,
    );
    decls.push(`${prefix}-color:${colorValue}`);
    mobileDecls.push(`${prefix}-size-mobile:${style.sizeMobile}px`);
  }

  return `:root{${decls.join(";")};${mobileDecls.join(";")}}`;
}
