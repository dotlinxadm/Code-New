import { serverApiCall } from "./serverApi";

// Bounded to keep the number of backend requests reasonable; this is a
// discoverability signal for crawlers, not the page the shopper actually browses.
const MAX_CATEGORIES = 10;
const MAX_PRODUCTS = 50;

export async function getShopProductsForSeo(shopId) {
  const { status, data: categories } = await serverApiCall("GET_CATEGORY", {
    shop_id: shopId,
  });

  if (!status || !categories?.length) return [];

  const productLists = await Promise.all(
    categories
      .slice(0, MAX_CATEGORIES)
      .map((cat) =>
        serverApiCall("GET_CATEGORY_PRODUCTS", { category_id: cat.category_id })
      )
  );

  return productLists
    .filter((res) => res.status && res.data?.length)
    .flatMap((res) => res.data)
    .slice(0, MAX_PRODUCTS);
}

export function buildProductListJsonLd(products, shopName) {
  return {
    "@context": "https://schema.org",
    "@type": "ItemList",
    itemListElement: products.map((product, index) => {
      const variation = product?.product_price?.[0];

      return {
        "@type": "ListItem",
        position: index + 1,
        item: {
          "@type": "Product",
          name: product.product_name,
          image: product.product_image,
          ...(shopName && { brand: { "@type": "Brand", name: shopName } }),
          ...(variation && {
            offers: {
              "@type": "Offer",
              price: variation.purchasing_amount,
              priceCurrency: "AED",
              availability:
                parseInt(variation.availability, 10) > 0
                  ? "https://schema.org/InStock"
                  : "https://schema.org/OutOfStock",
            },
          }),
        },
      };
    }),
  };
}
