"use client";

import { useState } from "react";

const WP_ORIGIN =
  process.env.NEXT_PUBLIC_WORDPRESS_URL ?? "http://localhost:8080";

type FormStatus = "idle" | "loading" | "success" | "error";

export function MailingListForm({
  intro = "To find out about upcoming events and performances, join the mailing list below.",
  buttonLabel = "Subscribe",
}: {
  intro?: string;
  buttonLabel?: string;
}) {
  const [status, setStatus] = useState<FormStatus>("idle");
  const [message, setMessage] = useState<string | null>(null);

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = e.currentTarget;
    const email = new FormData(form).get("email");
    if (typeof email !== "string" || !email.trim()) {
      return;
    }

    setStatus("loading");
    setMessage(null);

    try {
      const res = await fetch(
        `${WP_ORIGIN}/wp-json/feedingback/v1/subscribe`,
        {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ email: email.trim() }),
        },
      );
      const data = (await res.json()) as { message?: string };

      if (!res.ok) {
        throw new Error(
          data.message ?? "Subscription failed. Please try again.",
        );
      }

      const successMessage = data.message ?? "Successfully subscribed!";
      form.reset();
      setStatus("success");
      setMessage(successMessage);
    } catch (err) {
      setStatus("error");
      setMessage(
        err instanceof Error ? err.message : "Subscription failed. Please try again.",
      );
    }
  }

  const inputClass =
    "min-w-0 flex-1 border border-white/40 bg-white px-2.5 py-2 text-sm text-foreground outline-none transition-colors placeholder:text-muted focus:border-white";

  return (
    <div className="mt-[35px] max-w-sm">
      <p className="type-body text-white/90">{intro}</p>

      <form onSubmit={handleSubmit} className="mt-4 flex flex-col gap-3">
        <div className="flex flex-col gap-2 sm:flex-row sm:items-stretch">
          <label className="sr-only" htmlFor="mailing-list-email">
            Email address
          </label>
          <input
            id="mailing-list-email"
            name="email"
            type="email"
            required
            autoComplete="email"
            placeholder="Email"
            disabled={status === "loading"}
            className={inputClass}
          />
          <button
            type="submit"
            disabled={status === "loading"}
            className="type-nav shrink-0 cursor-pointer rounded bg-white px-3 py-1.5 text-ink transition-colors hover:bg-white/90 disabled:cursor-not-allowed disabled:opacity-60"
          >
            {status === "loading" ? "Subscribing…" : buttonLabel}
          </button>
        </div>

        {message && (
          <p
            role="status"
            className={`type-caption ${
              status === "error" ? "text-red-200" : "text-white/80"
            }`}
          >
            {message}
          </p>
        )}
      </form>
    </div>
  );
}
