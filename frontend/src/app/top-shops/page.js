import RecommendShopList from "@/section/RecommendShopsList";

export const metadata = {
  title: "Top Shops",
  description:
    "Discover the top-rated and most popular shops on Moving Bazaar across the UAE.",
};

export default async function recommentShops ()  {
    return <RecommendShopList />
}