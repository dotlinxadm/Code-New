"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { useSelector } from "react-redux";
import { Home, LayoutGrid, ShoppingCart, User } from "lucide-react";
import { isUserLoggedIn } from "@/utils/auth/clientAuth";

export default function BottomNav() {
  const pathname = usePathname();
  const cartItems = useSelector((state) => state.cart.items);
  const [isLoggedIn, setIsLoggedIn] = useState(false);

  useEffect(() => {
    setIsLoggedIn(isUserLoggedIn());

    const handleAuthChange = () => setIsLoggedIn(isUserLoggedIn());
    window.addEventListener("authChange", handleAuthChange);
    return () => window.removeEventListener("authChange", handleAuthChange);
  }, []);

  const items = [
    { label: "Home", href: "/", icon: Home, match: (p) => p === "/" },
    {
      label: "Categories",
      href: "/shops",
      icon: LayoutGrid,
      match: (p) => p === "/shops" || p.startsWith("/category"),
    },
    {
      label: "Cart",
      href: isLoggedIn ? "/cart" : "/signin",
      icon: ShoppingCart,
      match: (p) => p === "/cart",
      badge: cartItems?.length || 0,
    },
    {
      label: "Account",
      href: isLoggedIn ? "/profile" : "/signin",
      icon: User,
      match: (p) => p === "/profile" || p === "/signin" || p === "/signup",
    },
  ];

  return (
    <nav className="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-gray-200 shadow-[0_-2px_10px_rgba(0,0,0,0.06)]">
      <div className="grid grid-cols-4">
        {items.map(({ label, href, icon: Icon, match, badge }) => {
          const active = match(pathname);
          return (
            <Link
              key={label}
              href={href}
              className={`relative flex flex-col items-center justify-center gap-0.5 py-2.5 text-xs font-medium transition-colors ${
                active ? "text-primary" : "text-gray-500"
              }`}
            >
              <span className="relative">
                <Icon size={22} strokeWidth={active ? 2.5 : 2} />
                {badge > 0 && (
                  <span className="absolute -top-1.5 -right-2 bg-red-500 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center">
                    {badge}
                  </span>
                )}
              </span>
              {label}
            </Link>
          );
        })}
      </div>
    </nav>
  );
}
