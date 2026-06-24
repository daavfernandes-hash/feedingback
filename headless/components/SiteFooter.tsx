import Link from "next/link";
import type { PressFooterData } from "@/lib/wordpress";
import { siteConfig, type NavItem } from "@/lib/site";
import { Icon } from "./Icon";
import { MailingListForm } from "./MailingListForm";
import { PressKitBridge } from "./PressKitBridge";
import { PressKitButton } from "./PressKitButton";
import { PressPublications } from "./PressPublications";
import { ContactMenu } from "./ContactMenu";

function ExternalArrow() {
  return (
    <span
      aria-hidden="true"
      className="material-symbols-outlined leading-none"
      style={{
        fontSize: "1em",
        fontVariationSettings: "'opsz' 20, 'wght' 400, 'GRAD' 0, 'FILL' 0",
      }}
    >
      arrow_outward
    </span>
  );
}

function FooterLink({ item, active = false }: { item: NavItem; active?: boolean }) {
  const isExternal = item.href.startsWith("http");
  const className = `type-nav inline-flex cursor-pointer items-center gap-0.5 rounded px-3 py-1.5 transition-colors ${
    active
      ? "bg-white/15 text-white"
      : "text-white/90 hover:bg-white/10 hover:text-white"
  }`;

  const content = (
    <>
      {item.label}
      {item.label === "Bandcamp" && <ExternalArrow />}
    </>
  );

  return isExternal ? (
    <a
      href={item.href}
      target="_blank"
      rel="noopener noreferrer"
      className={className}
    >
      {content}
    </a>
  ) : (
    <Link href={item.href} className={className}>
      {content}
    </Link>
  );
}

function FooterPanelButton({
  label,
  href,
  icon,
}: {
  label: string;
  href: string;
  icon: "download" | "lock";
}) {
  const className =
    "type-nav inline-flex cursor-pointer items-center justify-center gap-1.5 border border-white px-4 py-2 text-white transition-colors hover:bg-white/10";

  const content = (
    <>
      {label}
      <Icon name={icon} size={16} />
    </>
  );

  if (href) {
    return (
      <a
        href={href}
        target="_blank"
        rel="noopener noreferrer"
        className={className}
      >
        {content}
      </a>
    );
  }

  return <span className={className}>{content}</span>;
}

// WordPress stores footer hrefs with a trailing slash (e.g. "/biography/"),
// so normalize before comparing to the route's activeHref ("/biography").
function normalizeHref(href: string) {
  return href.replace(/\/+$/, "") || "/";
}

export function SiteFooter({
  press,
  activeHref = "/",
}: {
  press: PressFooterData;
  activeHref?: string;
}) {
  return (
    <footer
      id="biography"
      className="mt-16 scroll-mt-8 text-white"
    >
      <div className="relative flex min-h-[490px] flex-col lg:flex-row lg:items-stretch">
        {/* Press and publications */}
        <section className="relative z-0 flex min-h-[490px] min-w-0 flex-1 flex-col bg-[#2B2B2B] px-6 py-8 sm:px-10">
          <PressPublications items={press.publications} />

          <p className="type-caption relative z-10 mt-auto shrink-0 pt-6 text-left text-white/70">
            {siteConfig.copyright}
            <span className="mx-2" aria-hidden="true">
              |
            </span>
            <a
              href="https://www.davefernandes.io"
              target="_blank"
              rel="noopener noreferrer"
              className="cursor-pointer underline-offset-2 transition-colors hover:text-white hover:underline"
            >
              Site made by Dave &#12484;
            </a>
          </p>
        </section>

        {/* Press kit and CV — grey (above overflowing press images) */}
        <section className="relative z-10 flex min-h-[490px] w-full shrink-0 flex-col bg-[#666666] px-6 py-8 sm:px-10 lg:w-[500px]">
          <h2 className="type-heading shrink-0 text-white">
            {press.panelHeading}
          </h2>

          <div className="mt-6 flex flex-wrap gap-3">
            {press.artistCvUrl ? (
              <FooterPanelButton
                label={press.artistCvLabel}
                href={press.artistCvUrl}
                icon="download"
              />
            ) : null}
            {press.professionalCvUrl ? (
              <FooterPanelButton
                label={press.professionalCvLabel}
                href={press.professionalCvUrl}
                icon="download"
              />
            ) : null}
            {press.pressKitAvailable ? <PressKitButton /> : null}
            <PressKitBridge available={press.pressKitAvailable} />
          </div>

          <MailingListForm
            intro={press.mailingList.intro}
            buttonLabel={press.mailingList.buttonLabel}
          />

          {press.footerLinks.length > 0 ? (
            <nav className="mt-auto -ml-3 flex shrink-0 flex-wrap gap-1 pt-6">
              {press.footerLinks.map((item) =>
                item.label === "Contact" ? (
                  <ContactMenu key={item.label} variant="footer" />
                ) : (
                  <FooterLink
                    key={item.label}
                    item={item}
                    active={normalizeHref(item.href) === normalizeHref(activeHref)}
                  />
                ),
              )}
            </nav>
          ) : null}
        </section>
      </div>
    </footer>
  );
}
