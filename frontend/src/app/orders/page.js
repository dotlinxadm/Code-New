import Order from "@/section/User/orders";

export const metadata = {
  title: "My Orders",
  robots: { index: false, follow: false },
};

export default async function recommentShops ()  {
    return <Order />
}