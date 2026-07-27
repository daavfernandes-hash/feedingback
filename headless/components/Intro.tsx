export function Intro({ html }: { html: string }) {
  return (
    <section className="px-6 pt-8 sm:px-10">
      <div
        className="type-body-intro intro-content max-w-2xl text-foreground"
        dangerouslySetInnerHTML={{ __html: html }}
      />
    </section>
  );
}
