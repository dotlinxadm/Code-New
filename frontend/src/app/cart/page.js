import { redirect } from "next/navigation";
import CartPage from "@/section/Cart/CartPage";
import { cookies as getCookies } from "next/headers";
import UnauthorizedPage from "@/components/UnauthorizedPage";

export const metadata = {
  title: "Your Cart",
  robots: { index: false, follow: false },
};

export default async function Cart({ params }) {
  const cookieStore = await getCookies();
  const token = cookieStore.get("token")?.value;

  if (!token) {
    return <UnauthorizedPage />;
  }

  return <CartPage />;
}
