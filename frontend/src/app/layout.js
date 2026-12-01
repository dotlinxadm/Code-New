import { Sora } from "next/font/google";
import { ReduxProvider } from "@/store/Provider";
import "react-toastify/dist/ReactToastify.css";
import "./globals.css";
import LayoutWrapper from "@/components/LayoutWrapper";
import { Suspense } from "react";
import ToastProvider from "@/components/ToastContainer";

const brandSans = Sora({
  variable: "--font-brand-sans",
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800"],
});

const SITE_URL = "https://movingbazaar.com";
const SITE_NAME = "Moving Bazaar";
const SITE_DESCRIPTION =
  "Moving Bazaar is a UAE online marketplace where you can shop groceries, fashion, and everyday essentials from local shops in Dubai and Abu Dhabi, with fast doorstep delivery.";

export const metadata = {
  metadataBase: new URL(SITE_URL),
  title: {
    default: `${SITE_NAME} - Online Shopping in UAE for Groceries, Fashion & More`,
    template: `%s | ${SITE_NAME}`,
  },
  description: SITE_DESCRIPTION,
  keywords: [
    "Moving Bazaar",
    "online shopping UAE",
    "online grocery Dubai",
    "online marketplace UAE",
    "shop online Abu Dhabi",
    "UAE ecommerce",
  ],
  applicationName: SITE_NAME,
  icons: {
    icon: "/favicon.ico",
  },
  alternates: {
    canonical: "/",
  },
  openGraph: {
    type: "website",
    locale: "en_AE",
    url: SITE_URL,
    siteName: SITE_NAME,
    title: `${SITE_NAME} - Online Shopping in UAE`,
    description: SITE_DESCRIPTION,
  },
  twitter: {
    card: "summary_large_image",
    title: `${SITE_NAME} - Online Shopping in UAE`,
    description: SITE_DESCRIPTION,
  },
  robots: {
    index: true,
    follow: true,
  },
};

const organizationJsonLd = {
  "@context": "https://schema.org",
  "@type": "Organization",
  name: SITE_NAME,
  url: SITE_URL,
  logo: `${SITE_URL}/icons/logo.svg`,
  sameAs: [
    "https://www.instagram.com/wemovingbazaar/",
    "https://x.com/movingbazaar",
    "https://www.facebook.com/wemovingbazaar/",
    "https://www.linkedin.com/company/moving-bazaar/",
  ],
};

const websiteJsonLd = {
  "@context": "https://schema.org",
  "@type": "WebSite",
  name: SITE_NAME,
  url: SITE_URL,
  potentialAction: {
    "@type": "SearchAction",
    target: `${SITE_URL}/search?q={search_term_string}&type=products`,
    "query-input": "required name=search_term_string",
  },
};

export default function RootLayout({ children }) {
  return (
    <html lang="en">
      <head>
        <link rel="preconnect" href="https://admin.movingbazaar.com" />
        <link rel="dns-prefetch" href="https://admin.movingbazaar.com" />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(organizationJsonLd) }}
        />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(websiteJsonLd) }}
        />
      </head>
      <body className={`${brandSans.variable} antialiased`}>
        <ToastProvider />
        <ReduxProvider>
          <Suspense
            fallback={<div className="p-6 text-center">Loading...</div>}
          >
            <LayoutWrapper>{children}</LayoutWrapper>
          </Suspense>
        </ReduxProvider>
      </body>
    </html>
  );
}
