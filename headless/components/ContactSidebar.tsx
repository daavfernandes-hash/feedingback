"use client";

import { useState } from "react";
import { useContact } from "./ContactProvider";
import { Icon } from "./Icon";

function Field({
  label,
  name,
  type = "text",
  required = false,
  textarea = false,
}: {
  label: string;
  name: string;
  type?: string;
  required?: boolean;
  textarea?: boolean;
}) {
  const inputClass =
    "border border-zinc-300 bg-white px-2.5 py-2 text-sm text-foreground outline-none transition-colors focus:border-foreground";

  return (
    <label className="flex flex-col gap-1">
      <span className="type-nav text-foreground">
        {label}
        {required && <span aria-hidden="true"> *</span>}
      </span>
      {textarea ? (
        <textarea
          name={name}
          required={required}
          rows={10}
          className={`${inputClass} min-h-[240px] resize-none`}
        />
      ) : (
        <input
          name={name}
          type={type}
          required={required}
          className={inputClass}
        />
      )}
    </label>
  );
}

export function ContactSidebar() {
  const { open, close } = useContact();
  const [sent, setSent] = useState(false);

  function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    // No backend endpoint yet — surface a success state and reset the form.
    e.currentTarget.reset();
    setSent(true);
  }

  function handleClose() {
    close();
    setSent(false);
  }

  return (
    <aside
      role="dialog"
      aria-label="Contact form"
      aria-hidden={!open}
      className={`fixed right-0 top-0 z-40 flex h-screen w-full flex-col bg-zinc-100 transition-transform duration-300 ease-in-out sm:w-[380px] ${
        open ? "translate-x-0" : "pointer-events-none translate-x-full"
      }`}
    >
      <div className="flex items-center justify-between px-5 py-4">
        <h2 className="type-heading">Contact</h2>
        <button
          type="button"
          onClick={handleClose}
          aria-label="Close contact form"
          className="flex items-center text-foreground transition-colors hover:text-muted"
        >
          <Icon name="close" size={24} />
        </button>
      </div>

      <div className="flex-1 overflow-y-auto px-5 py-5">
        {sent ? (
          <div className="flex flex-col gap-4">
            <p className="type-body text-foreground">
              Thanks — your message has been sent. I&rsquo;ll be in touch soon.
            </p>
            <div>
              <button
                type="button"
                onClick={() => setSent(false)}
                className="type-nav rounded bg-ink px-3 py-1.5 text-white transition-colors hover:bg-foreground"
              >
                Send another
              </button>
            </div>
          </div>
        ) : (
          <form onSubmit={handleSubmit} className="flex flex-col gap-3">
            <p className="type-body text-foreground">
              For bookings, press and enquiries reach out to me directly.
            </p>
            <Field label="First name" name="firstName" required />
            <Field label="Last name" name="lastName" required />
            <Field label="Email" name="email" type="email" required />
            <Field label="Phone" name="phone" type="tel" />
            <Field label="Message" name="message" textarea />

            <div className="mt-1 flex justify-end gap-2">
              <button
                type="button"
                onClick={handleClose}
                className="type-nav rounded px-3 py-1.5 text-foreground transition-colors hover:bg-zinc-200"
              >
                Cancel
              </button>
              <button
                type="submit"
                className="type-nav rounded bg-ink px-3 py-1.5 text-white transition-colors hover:bg-foreground"
              >
                Send
              </button>
            </div>
          </form>
        )}
      </div>
    </aside>
  );
}
