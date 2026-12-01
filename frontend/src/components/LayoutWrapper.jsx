// components/Layout/LayoutWrapper.jsx
"use client";

import { useSearchParams, usePathname } from "next/navigation";
import Navbar from "@/components/Layout/Navbar";
import Partners from "@/components/Layout/Partners";
import Footer from "@/components/Layout/Footer";
import BottomNav from "@/components/Layout/BottomNav";

export default function LayoutWrapper({ children }) {
  const searchParams = useSearchParams();
  const pathname = usePathname();

  const isMobile = searchParams.get("isMobile") === "true";
  const hideByPath = pathname.startsWith("/mobile");

  const hideLayout = isMobile || hideByPath;

  return (
    <>
      {!hideLayout && <Navbar />}
      <div className={!hideLayout ? "pb-16 md:pb-0" : ""}>{children}</div>
      {!hideLayout && <Partners />}
      {!hideLayout && <Footer />}
      {!hideLayout && <BottomNav />}
    </>
  );
}
