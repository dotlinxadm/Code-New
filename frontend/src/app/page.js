import Banner from "@/section/Home/Banner";
// import BottomBanner from "@/section/Home/BottomBanner";
import MarketList from "@/section/Home/Market"; 
import RecommendShop from "@/section/Home/RecommendShop";
import Shops from "@/section/Home/Shops";

export default function Home() {
  return (
    <div className="px-4 md:px-6 lg:px-12">
      <Banner />
      <MarketList />
      {/* <RecommendShop /> */}
      {/* <BottomBanner /> */}
      <Shops />
    </div>
  );
}
