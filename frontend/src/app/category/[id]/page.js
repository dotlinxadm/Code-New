import CategoryPage from "@/section/Category/CategoryPage";
import { serverApiCall } from "@/utils/serverApi";
import { getShopProductsForSeo, buildProductListJsonLd } from "@/utils/seo";

const FALLBACK_METADATA = {
  title: "Shop Categories",
  description:
    "Browse product categories from this shop on Moving Bazaar and find what you need, delivered fast across the UAE.",
};

export async function generateMetadata({ params }) {
  const { id } = await params;
  const { status, data: shop } = await serverApiCall("GET_SHOP", { shop_id: id });

  if (!status || !shop?.shop_name) {
    return FALLBACK_METADATA;
  }

  const title = `${shop.shop_name}${shop.service_name ? ` - ${shop.service_name}` : ""}`;
  const description = `Order from ${shop.shop_name} on Moving Bazaar. Browse categories and products, and get them delivered fast across the UAE.`;

  return {
    title,
    description,
    openGraph: {
      title: `${title} | Moving Bazaar`,
      description,
      images: shop.shop_image ? [shop.shop_image] : undefined,
    },
  };
}

export default async function Category({ params }) {
  const { id } = await params;
  const [{ data: shop }, products] = await Promise.all([
    serverApiCall("GET_SHOP", { shop_id: id }),
    getShopProductsForSeo(id),
  ]);

  return (
    <>
      {products.length > 0 && (
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{
            __html: JSON.stringify(
              buildProductListJsonLd(products, shop?.shop_name)
            ),
          }}
        />
      )}
      <CategoryPage id={id} />
    </>
  );
}
