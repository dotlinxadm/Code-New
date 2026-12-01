import { GetAPIEndPoints } from "./apiEndPoints";

const API_BASE_URL = process.env.NEXT_PUBLIC_BASE_API_URL;

/**
 * Minimal POST-only API caller for use in Server Components (generateMetadata,
 * sitemap, etc). Unlike utils/fetchApi.js, this never touches `document` or
 * cookies, so it's safe to run on the server.
 */
export async function serverApiCall(endpoint, payload = {}) {
  try {
    const response = await fetch(`${API_BASE_URL}/api/user${GetAPIEndPoints(endpoint)}`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
      next: { revalidate: 3600 },
    });

    if (!response.ok) {
      return { status: false, data: null };
    }

    const result = await response.json();
    return { status: result?.status, data: result?.responseData };
  } catch {
    return { status: false, data: null };
  }
}
