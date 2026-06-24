import { revalidateTag } from "next/cache";
import { NextRequest, NextResponse } from "next/server";

export async function POST(request: NextRequest) {
  const secret = request.nextUrl.searchParams.get("secret");
  if (secret !== process.env.REVALIDATE_SECRET) {
    return NextResponse.json({ message: "Invalid token" }, { status: 401 });
  }
  // Next 16: the single-arg form is deprecated. `{ expire: 0 }` expires the tag
  // immediately, which is the documented pattern for external webhooks (WordPress)
  // that need content to go live within seconds rather than stale-while-revalidate.
  revalidateTag("wordpress", { expire: 0 });
  return NextResponse.json({ revalidated: true, now: Date.now() });
}
