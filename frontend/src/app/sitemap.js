import { serverApiCall } from "@/utils/serverApi";

const SITE_URL = "https://movingbazaar.com";
const MAX_SHOP_PAGES = 50; // safety cap: 10 shops/page => up to 500 shops

const staticRoutes = [
  { path: "/", priority: 1.0, changeFrequency: "daily" },
  { path: "/shops", priority: 0.9, changeFrequency: "daily" },
  { path: "/top-shops", priority: 0.8, changeFrequency: "daily" },
  { path: "/signin", priority: 0.3, changeFrequency: "monthly" },
  { path: "/signup", priority: 0.3, changeFrequency: "monthly" },
  { path: "/about-us", priority: 0.5, changeFrequency: "monthly" },
  { path: "/privacy-policy", priority: 0.3, changeFrequency: "yearly" },
  { path: "/terms-and-conditions", priority: 0.3, changeFrequency: "yearly" },
  { path: "/return-policy", priority: 0.3, changeFrequency: "yearly" },
  { path: "/shipping-policy", priority: 0.3, changeFrequency: "yearly" },
];

async function getAllShopIds() {
  const shopIds = [];

  for (let page = 0; page < MAX_SHOP_PAGES; page++) {
    const { status, data } = await serverApiCall("GET_HOME_NEARBY_SHOPS_ON", {
      page,
    });

    if (!status || !data?.length) break;

    shopIds.push(...data.map((shop) => shop.shop_id));

    if (data.length < 10) break; // last page
  }

  return shopIds;
}

export default async function sitemap() {
  const lastModified = new Date();
  const shopIds = await getAllShopIds();

  const shopRoutes = shopIds.map((shopId) => ({
    url: `${SITE_URL}/category/${shopId}`,
    lastModified,
    changeFrequency: "daily",
    priority: 0.7,
  }));

  return [
    ...staticRoutes.map((route) => ({
      url: `${SITE_URL}${route.path}`,
      lastModified,
      changeFrequency: route.changeFrequency,
      priority: route.priority,
    })),
    ...shopRoutes,
  ];
}
