/**
 * Static site content.
 *
 * NOTE: The intro/biography copy and footer links below are currently hard-coded
 * because they are NOT yet exposed by the WordPress REST API. On the backend,
 * the biography/footer live in the theme's "Footer Content" manager (stored as
 * options) and are not registered for REST. Once those are exposed (e.g. via a
 * custom `/wp-json` route or option meta), this file can fetch them instead.
 */

export interface NavItem {
  label: string;
  href: string;
}

export const siteConfig = {
  name: "Kusum Normoyle",
  nav: [
    { label: "Projects", href: "/" },
    { label: "Biography", href: "/biography" },
    { label: "Bandcamp", href: "https://bandcamp.com" },
    { label: "Contact", href: "/contact" },
  ] as NavItem[],

  intro:
    "Kusum Normoyle is an Australian Noise musician and contemporary artist. She works in performance, video, installation and recording. Her experimental, non-linguistic, voice-body and it\u2019s relation with audio amplification, are the primary source of her work. She\u2019s presented in numerous national and international exhibitions and institutions.",

  biography: [
    "Kusum Normoyle is a musician and artist working with voice for performance, video and installation. She takes screaming, feedback, resonance and intervention and puts them to work in outdoor, gallery, experimental and dance music contexts. Her work and research is particularly focused on the relation of body, voice, acoustic feedback to audio amplification systems of scale.",
    "Her work has been included in numerous national and international galleries and events including: Borderlands, Dark Mofo; Arts House (VIC); TarraWarra Biennial 2018: From Will to Form; This is a Voice, MAAS & The Wellcome Collection; The Substation; Bergen Kunsthall; Red Bull Music Academy; Artspace Sydney; Primavera: Young Australian Artists; Redlands Konica Minolta Art Prize; ISSUE Project Room NYC; SuperDeluxe at Artspace for the 17th Biennale of Sydney; Liquid Architecture; N.K Berlin; UrBANGUILD JPN; DOGODEK/THE EVENT: 29th Biennial of Graphic Art, Slovenia; Dunedin Public Art Gallery; City Gallery Wellington.",
  ],

  collaborations: [
    { label: "HVISKE", href: "https://soundcloud.com" },
    { label: "Hard Hat", href: "https://soundcloud.com" },
  ],

  footerLinks: [
    { label: "Projects", href: "/" },
    { label: "Biography", href: "/biography" },
    { label: "Bandcamp", href: "https://bandcamp.com" },
    { label: "Contact", href: "/contact" },
  ] as NavItem[],

  copyright: "\u00A9 KUSUM NORMOYLE. All rights reserved.",

  biographyHero: {
    src: "/images/biography-hero.png",
    alt: "Kusum Normoyle performing with a microphone and amplifier in a sunlit public square",
    width: 1024,
    height: 674,
  },
};
