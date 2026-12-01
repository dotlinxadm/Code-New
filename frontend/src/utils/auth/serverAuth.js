import { cookies } from "next/headers";

export const isUserLoggedInServer = () => {
  const cookieStore = cookies();
  const token = cookieStore.get("token")?.value;
  const is_verified = cookieStore.get("is_verified")?.value;
  return Boolean(token && is_verified === "true");
};