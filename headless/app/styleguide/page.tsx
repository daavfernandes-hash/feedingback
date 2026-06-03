import type { Metadata } from "next";
import Link from "next/link";
import { Icon } from "@/components/Icon";

export const metadata: Metadata = {
  title: "Style Guide — Kusum Normoyle",
  description: "Typography, colour, and UI reference for the site.",
};

const colors = [
  { name: "background", token: "--color-background", hex: "#ffffff", usage: "Page background" },
  { name: "foreground", token: "--color-foreground", hex: "#000000", usage: "Primary text" },
  { name: "muted", token: "--color-muted", hex: "#999999", usage: "Labels, meta, categories" },
  { name: "accent", token: "--color-accent", hex: "#000000", usage: "Accent (reserved)" },
  { name: "ink", token: "--color-ink", hex: "#000000", usage: "Footer, buttons, logo" },
  { name: "zinc-100", token: "—", hex: "#f4f4f5", usage: "Filter bar, contact panel, nav hover" },
  { name: "zinc-200", token: "—", hex: "#e4e4e7", usage: "Borders, dividers" },
  { name: "white/80", token: "—", hex: "rgba(255,255,255,0.8)", usage: "Biography body on dark" },
  { name: "white/70", token: "—", hex: "rgba(255,255,255,0.7)", usage: "Footer caption on dark" },
];

const fonts = [
  {
    name: "Inter",
    role: "Headings, body, nav, meta",
    href: "https://fonts.google.com/specimen/Inter",
    fontClass: "font-sans",
  },
  {
    name: "DM Mono",
    role: "Project category tags",
    href: "https://fonts.google.com/specimen/DM+Mono",
    fontClass: "font-mono",
  },
];

interface TypeSpec {
  className: string;
  name: string;
  usage: string;
  font: string;
  sizeDesktop: string;
  sizeMobile?: string;
  weight: string;
  sample: string;
  extra?: string;
  onDark?: boolean;
}

const typeSpecs: TypeSpec[] = [
  {
    className: "type-heading",
    name: "Heading",
    usage: "Section headings (Biography, Contact sidebar)",
    font: "Inter",
    sizeDesktop: "18px / 1.4",
    sizeMobile: "16px",
    weight: "500 Medium",
    sample: "Biography",
  },
  {
    className: "type-label",
    name: "Label",
    usage: "Quiet section labels (Projects)",
    font: "Inter",
    sizeDesktop: "18px / 1.4 · muted",
    sizeMobile: "16px",
    weight: "400 Regular",
    sample: "Projects",
    extra: "color: var(--color-muted)",
  },
  {
    className: "type-nav",
    name: "Navigation",
    usage: "Header & footer links, filter bar, form labels, buttons",
    font: "Inter",
    sizeDesktop: "14px / 1.4",
    weight: "400 Regular",
    sample: "Projects   Biography   Bandcamp   Contact",
  },
  {
    className: "type-body-intro",
    name: "Body intro",
    usage: "Intro paragraph under the logo",
    font: "Inter",
    sizeDesktop: "16px / 24px line-height",
    weight: "400 Regular",
    sample:
      "Kusum Normoyle is an Australian Noise musician and contemporary artist. She works in performance, video, installation and recording.",
  },
  {
    className: "type-body",
    name: "Body",
    usage: "Biography paragraphs",
    font: "Inter",
    sizeDesktop: "14px / 24px line-height",
    weight: "400 Regular",
    sample:
      "Kusum Normoyle is a musician and artist working with voice for performance, video and installation.",
    onDark: true,
  },
  {
    className: "type-project-title",
    name: "Project title",
    usage: "Project card titles",
    font: "Inter",
    sizeDesktop: "22px / 22px line-height",
    weight: "400 Regular",
    sample: "Solid (Loud) Matter / 2: Borderlands / Dark Mofo",
  },
  {
    className: "type-meta",
    name: "Meta",
    usage: "Project year",
    font: "Inter",
    sizeDesktop: "14px / 1.4 · muted",
    weight: "400 Regular",
    sample: "2019",
    extra: "color: var(--color-muted)",
  },
  {
    className: "type-category",
    name: "Category",
    usage: "Project category tags (links on hover: black + underline)",
    font: "DM Mono",
    sizeDesktop: "12px / 1.4 · muted",
    weight: "400 Regular",
    sample: "Electronic · Performance · Live",
    extra: "color: var(--color-muted)",
  },
  {
    className: "type-caption",
    name: "Caption",
    usage: "Copyright & fine print",
    font: "Inter",
    sizeDesktop: "12px / 1.4 · 0.02em tracking",
    weight: "400 Regular",
    sample: "© KUSUM NORMOYLE. All rights reserved.",
    onDark: true,
  },
];

const icons = [
  { name: "menu", usage: "Open mobile nav", size: 28 },
  { name: "close", usage: "Close filters / contact / mobile nav", size: 24 },
  { name: "filter_list", usage: "Open filters", size: 24 },
  { name: "undo", usage: "Reset filters", size: 24 },
  { name: "arrow_outward", usage: "External link (Bandcamp)", size: "1em" },
];

function Section({
  id,
  title,
  children,
}: {
  id: string;
  title: string;
  children: React.ReactNode;
}) {
  return (
    <section id={id} className="border-t border-zinc-200 py-12 first:border-t-0 first:pt-0">
      <h2 className="type-label mb-8">{title}</h2>
      {children}
    </section>
  );
}

function SpecRow({ spec }: { spec: TypeSpec }) {
  const sizeLine = spec.sizeMobile
    ? `${spec.sizeDesktop} · mobile: ${spec.sizeMobile}`
    : spec.sizeDesktop;

  return (
    <div className="grid gap-4 border-b border-zinc-100 pb-10 last:border-0 last:pb-0 sm:grid-cols-[220px_1fr]">
      <div className="text-sm">
        <p className="font-mono text-sm text-foreground">.{spec.className}</p>
        <p className="type-meta mt-1 font-medium text-foreground">{spec.name}</p>
        <p className="type-caption mt-2 text-muted">{spec.usage}</p>
        <dl className="type-caption mt-3 space-y-1 text-muted">
          <div>
            <dt className="inline font-medium text-foreground/70">Font </dt>
            <dd className="inline">{spec.font}</dd>
          </div>
          <div>
            <dt className="inline font-medium text-foreground/70">Size </dt>
            <dd className="inline">{sizeLine}</dd>
          </div>
          <div>
            <dt className="inline font-medium text-foreground/70">Weight </dt>
            <dd className="inline">{spec.weight}</dd>
          </div>
          {spec.extra && (
            <div>
              <dt className="inline font-medium text-foreground/70">Note </dt>
              <dd className="inline">{spec.extra}</dd>
            </div>
          )}
        </dl>
      </div>
      <div className="flex min-h-[3rem] items-center rounded-lg bg-zinc-50 px-4 py-3">
        {spec.onDark ? (
          <span className={`${spec.className} rounded bg-ink px-3 py-2 text-white`}>
            {spec.sample}
          </span>
        ) : (
          <span className={spec.className}>{spec.sample}</span>
        )}
      </div>
    </div>
  );
}

export default function StyleGuide() {
  return (
    <main className="mx-auto max-w-5xl px-6 py-16 sm:px-10">
      <header className="border-b border-zinc-200 pb-8">
        <p className="type-label">Reference</p>
        <h1 className="mt-2 text-3xl font-bold tracking-tight text-foreground">
          Style guide
        </h1>
        <p className="type-body-intro mt-3 max-w-2xl text-muted">
          All design tokens and reusable styles for this site. Typography classes
          live in{" "}
          <code className="rounded bg-zinc-100 px-1.5 py-0.5 font-mono text-xs text-foreground">
            app/globals.css
          </code>
          . View live at{" "}
          <Link href="/" className="text-foreground underline underline-offset-2">
            homepage
          </Link>
          .
        </p>
        <nav className="type-nav mt-6 flex flex-wrap gap-x-4 gap-y-2 text-foreground">
          <a href="#colors" className="hover:underline">
            Colours
          </a>
          <a href="#typefaces" className="hover:underline">
            Typefaces
          </a>
          <a href="#typography" className="hover:underline">
            Typography
          </a>
          <a href="#ui" className="hover:underline">
            UI
          </a>
          <a href="#icons" className="hover:underline">
            Icons
          </a>
          <a href="#layout" className="hover:underline">
            Layout
          </a>
        </nav>
      </header>

      <Section id="colors" title="Colours">
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          {colors.map((c) => (
            <div
              key={c.name}
              className="overflow-hidden rounded-lg border border-zinc-200"
            >
              <div
                className="h-20 w-full border-b border-zinc-200"
                style={{ backgroundColor: c.hex }}
              />
              <div className="p-4">
                <p className="font-mono text-sm font-medium text-foreground">
                  {c.name}
                </p>
                <p className="type-caption mt-1 text-muted">{c.hex}</p>
                {c.token !== "—" && (
                  <p className="type-caption font-mono text-muted">{c.token}</p>
                )}
                <p className="type-caption mt-2 text-muted">{c.usage}</p>
              </div>
            </div>
          ))}
        </div>
      </Section>

      <Section id="typefaces" title="Typefaces">
        <div className="grid gap-6 sm:grid-cols-2">
          {fonts.map((f) => (
            <div key={f.name} className="rounded-lg border border-zinc-200 p-6">
              <p className={`${f.fontClass} text-5xl leading-none`}>Aa</p>
              <p className={`${f.fontClass} mt-2 text-sm text-muted`}>
                AaBbCcDd 0123456789
              </p>
              <h3 className="type-heading mt-4">{f.name}</h3>
              <p className="type-meta mt-1">{f.role}</p>
              <a
                href={f.href}
                target="_blank"
                rel="noopener noreferrer"
                className="type-caption mt-3 inline-block text-foreground underline underline-offset-2"
              >
                Google Fonts
              </a>
            </div>
          ))}
        </div>
      </Section>

      <Section id="typography" title="Typography">
        <p className="type-body mb-8 max-w-2xl text-muted">
          Mobile breakpoint: styles below 640px reduce heading and label to
          16px.
        </p>
        <div className="space-y-0">
          {typeSpecs.map((spec) => (
            <SpecRow key={spec.className} spec={spec} />
          ))}
        </div>
      </Section>

      <Section id="ui" title="UI components">
        <div className="space-y-12">
          {/* Nav */}
          <div>
            <h3 className="type-meta mb-4 font-medium text-foreground">
              Navigation link
            </h3>
            <div className="flex flex-wrap items-center gap-2">
              <span className="type-nav rounded px-3 py-1.5 text-foreground">
                Default
              </span>
              <span className="type-nav rounded bg-zinc-100 px-3 py-1.5 text-foreground">
                Active / open
              </span>
              <span className="type-nav inline-flex items-center gap-0.5 rounded px-3 py-1.5 text-foreground">
                Bandcamp
                <span
                  aria-hidden
                  className="material-symbols-outlined leading-none"
                  style={{
                    fontSize: "1em",
                    fontVariationSettings:
                      "'opsz' 20, 'wght' 400, 'GRAD' 0, 'FILL' 0",
                  }}
                >
                  arrow_outward
                </span>
              </span>
            </div>
          </div>

          {/* Filter bar */}
          <div>
            <h3 className="type-meta mb-4 font-medium text-foreground">
              Filter bar (271px collapsed)
            </h3>
            <div className="flex w-[271px] items-center justify-between bg-zinc-100 px-4 py-2.5">
              <span className="type-nav text-foreground">Filter by</span>
              <Icon name="filter_list" size={24} />
            </div>
          </div>

          {/* Buttons */}
          <div>
            <h3 className="type-meta mb-4 font-medium text-foreground">Buttons</h3>
            <div className="flex flex-wrap items-center gap-3">
              <button
                type="button"
                className="type-nav rounded bg-ink px-3 py-1.5 text-white"
              >
                Send
              </button>
              <button
                type="button"
                className="type-nav rounded px-3 py-1.5 text-foreground"
              >
                Cancel
              </button>
              <span className="inline-flex min-w-[20px] items-center justify-center rounded-sm bg-ink px-1 font-mono text-xs leading-5 text-white">
                3
              </span>
            </div>
          </div>

          {/* Form fields */}
          <div>
            <h3 className="type-meta mb-4 font-medium text-foreground">
              Form fields (contact sidebar)
            </h3>
            <div className="max-w-sm space-y-3 rounded-lg bg-zinc-100 p-5">
              <label className="flex flex-col gap-1">
                <span className="type-nav text-foreground">
                  First name <span aria-hidden>*</span>
                </span>
                <input
                  readOnly
                  placeholder=""
                  className="border border-zinc-300 bg-white px-2.5 py-2 text-sm text-foreground"
                />
              </label>
              <label className="flex flex-col gap-1">
                <span className="type-nav text-foreground">Message</span>
                <textarea
                  readOnly
                  rows={4}
                  className="min-h-[120px] resize-none border border-zinc-300 bg-white px-2.5 py-2 text-sm text-foreground"
                />
              </label>
            </div>
          </div>

          {/* Category link */}
          <div>
            <h3 className="type-meta mb-4 font-medium text-foreground">
              Category tag link
            </h3>
            <p className="type-category">
              <span className="text-muted">Electronic · </span>
              <span className="text-black underline">Live performance</span>
            </p>
          </div>

          {/* Footer bar */}
          <div>
            <h3 className="type-meta mb-4 font-medium text-foreground">
              Footer (on ink)
            </h3>
            <div className="rounded-lg bg-ink px-6 py-6">
              <p className="type-caption text-white/70">
                © KUSUM NORMOYLE. All rights reserved.
                <span className="mx-2" aria-hidden>
                  |
                </span>
                <span className="underline">Site made by Dave ツ</span>
              </p>
            </div>
          </div>
        </div>
      </Section>

      <Section id="icons" title="Icons">
        <p className="type-body mb-8 max-w-2xl text-muted">
          Material Symbols Outlined via{" "}
          <code className="font-mono text-xs text-foreground">Icon</code>{" "}
          component.{" "}
          <a
            href="https://fonts.google.com/icons"
            target="_blank"
            rel="noopener noreferrer"
            className="text-foreground underline underline-offset-2"
          >
            Full icon set
          </a>
          .
        </p>
        <div className="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
          {icons.map((i) => (
            <div
              key={i.name}
              className="flex items-center gap-4 rounded-lg border border-zinc-200 p-5"
            >
              {typeof i.size === "number" ? (
                <Icon name={i.name} size={i.size} />
              ) : (
                <span
                  className="type-nav inline-flex items-center"
                  style={{ fontSize: i.size }}
                >
                  Label
                  <Icon name={i.name} size={14} />
                </span>
              )}
              <div>
                <p className="font-mono text-sm text-foreground">{i.name}</p>
                <p className="type-caption text-muted">{i.usage}</p>
                <p className="type-caption text-muted">
                  {typeof i.size === "number" ? `${i.size}px` : i.size}
                </p>
              </div>
            </div>
          ))}
        </div>
      </Section>

      <Section id="layout" title="Layout">
        <dl className="type-body max-w-2xl space-y-4 text-muted">
          <div>
            <dt className="font-medium text-foreground">Page padding</dt>
            <dd className="mt-1">px-6 · sm:px-10</dd>
          </div>
          <div>
            <dt className="font-medium text-foreground">Projects grid</dt>
            <dd className="mt-1">
              1 col → sm:2 → md:3 → lg:5 · gap-x-6 gap-y-10
            </dd>
          </div>
          <div>
            <dt className="font-medium text-foreground">Filter panel</dt>
            <dd className="mt-1">
              Collapsed 271px max-width · columns max 6 items · 10px padding ·
              equal column widths
            </dd>
          </div>
          <div>
            <dt className="font-medium text-foreground">Contact sidebar</dt>
            <dd className="mt-1">
              380px (sm+) full height · pushes site sm:mr-[380px] · bg-zinc-100
            </dd>
          </div>
          <div>
            <dt className="font-medium text-foreground">Logo</dt>
            <dd className="mt-1">
              240px wide mobile · 462×205 desktop · max-w-full
            </dd>
          </div>
          <div>
            <dt className="font-medium text-foreground">Project card spacing</dt>
            <dd className="mt-1">
              Title → year 10px · year → categories 22px · divider mt-3
            </dd>
          </div>
          <div>
            <dt className="font-medium text-foreground">Thumbnail hover</dt>
            <dd className="mt-1">
              Grayscale · opacity 55%
            </dd>
          </div>
        </dl>
      </Section>
    </main>
  );
}
