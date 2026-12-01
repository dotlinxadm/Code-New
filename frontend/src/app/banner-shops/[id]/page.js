import BannerShop from "@/section/Home/BannerShop";

export const metadata = {
  title: "Featured Shops",
  description: "Explore featured shops and offers on Moving Bazaar.",
};

export default async function Category({ params }) {
  const { id } = await params;
  return <BannerShop id={id} />;
}
