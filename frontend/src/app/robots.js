export default function robots() {
  return {
    rules: [
      {
        userAgent: "*",
        allow: "/",
        disallow: ["/cart", "/profile", "/orders", "/payment-redirect", "/otp"],
      },
    ],
    sitemap: "https://movingbazaar.com/sitemap.xml",
  };
}
