import MarketWiseShopList from "@/section/Market/MarketWiseShopList";

export const metadata = {
  title: "Shops in this Market",
  description:
    "Browse shops available in this market category on Moving Bazaar.",
};

export default async function MarketPage({ params }) {
  const { id } = await params;

  return <MarketWiseShopList id={id} />;
}
