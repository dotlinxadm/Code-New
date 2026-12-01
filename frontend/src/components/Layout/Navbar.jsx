"use client";

import Link from "next/link";
import Image from "next/image";
import { useEffect, useState } from "react";
import { useSelector, useDispatch } from "react-redux";
import { fetchCart } from "@/store/features/cart/cartSlice";
import { isUserLoggedIn } from "@/utils/auth/clientAuth";
import { searchShops } from "@/services/homeService";
import { useRouter } from "next/navigation";

export default function Navbar() {
  const dispatch = useDispatch();
  const router = useRouter();
  const cartItems = useSelector((state) => state.cart.items);

  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [hasMounted, setHasMounted] = useState(false);

  const [showSearch, setShowSearch] = useState(false);
  const [searchType, setSearchType] = useState("shops"); // 'shops' or 'products'
  const [searchText, setSearchText] = useState("");
  const [searchResults, setSearchResults] = useState([]);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    setHasMounted(true);

    const status = isUserLoggedIn();
    setIsLoggedIn(status);

    if (status) {
      dispatch(fetchCart());
    }

    const handleAuthChange = () => {
      const status = isUserLoggedIn();
      setIsLoggedIn(status);

      if (status) {
        dispatch(fetchCart());
      }
    };

    window.addEventListener("authChange", handleAuthChange);

    return () => {
      window.removeEventListener("authChange", handleAuthChange);
    };
  }, [dispatch]);

  // Reset search when switching types
  useEffect(() => {
    setSearchText("");
    setSearchResults([]);
  }, [searchType]);

  // Debounced search effect
  useEffect(() => {
    if (searchType !== "shops" || searchText.length < 3) {
      setSearchResults([]);
      setLoading(false);
      return;
    }

    setLoading(true);

    const debounceTimer = setTimeout(async () => {
      const { status, data } = await searchShops({ search_keyword: searchText });
      if (status) {
        setSearchResults(data);
      } else {
        setSearchResults([]);
      }
      setLoading(false);
    }, 500); // 500ms debounce delay

    return () => clearTimeout(debounceTimer);
  }, [searchText, searchType]);

  const handleSearch = (value) => {
    setSearchText(value);
  };

  const handleSearchSubmit = (e) => {
    e.preventDefault();

    if (searchText.length >= 3) {
      // Navigate to products or shops search page
      router.push(`/search?q=${encodeURIComponent(searchText)}&type=${searchType}`);
      setShowSearch(false);
      setSearchText("");
    }
  };

  const handleSelectShop = (shopId) => {
    setSearchResults([]);
    setSearchText("");
    setShowSearch(false);
    router.push(`/category/${shopId}`);
  };

  return (
    <>
      <nav className="bg-white sticky top-0 z-10 border-b border-gray-100">
        <div className="lg:mx-10 px-2 sm:px-4">
          <div className="flex items-center justify-between h-16 gap-3">
            {/* Logo - Left */}
            <div className="flex-shrink-0">
              <Link href="/">
                <Image
                  src="/icons/logo.svg"
                  width={212}
                  height={30}
                  alt="Moving Bazaar"
                  priority
                />
              </Link>
            </div>

            {/* Search input - Desktop */}
            <div className="flex-1 max-w-2xl mx-2 sm:mx-4 hidden md:block">
              <form onSubmit={handleSearchSubmit}>
                <div className="relative">
                  {/* Combined Search Input with Toggle Inside */}
                  <div className="flex items-center border border-gray-200 rounded-full hover:border-gray-300 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-colors overflow-hidden bg-gray-50/60">
                    {/* Search Type Toggle - Inside Search Bar */}
                    <div className="flex items-center bg-gray-100 rounded-full m-1 p-1">
                      <button
                        type="button"
                        onClick={() => setSearchType("shops")}
                        className={`px-4 py-1.5 text-sm rounded-full font-medium transition-colors cursor-pointer ${searchType === "shops"
                            ? "bg-primary text-white"
                            : "text-gray-600 hover:text-gray-900"
                          }`}
                      >
                        Shops
                      </button>
                      <button
                        type="button"
                        onClick={() => setSearchType("products")}
                        className={`px-4 py-1.5 text-sm rounded-full font-medium transition-colors cursor-pointer ${searchType === "products"
                            ? "bg-primary text-white"
                            : "text-gray-600 hover:text-gray-900"
                          }`}
                      >
                        Products
                      </button>
                    </div>

                    {/* Search Input */}
                    <input
                      type="text"
                      placeholder={
                        searchType === "shops"
                          ? "Search Shops"
                          : "Search Products"
                      }
                      value={searchText}
                      onChange={(e) => handleSearch(e.target.value)}
                      className="flex-1 px-4 py-2 border-0 bg-transparent focus:border-0 focus:ring-0 focus:outline-none text-sm"
                    />

                    {/* Search Icon */}
                    <button type="submit" className="px-3 cursor-pointer text-gray-500 hover:text-primary transition-colors">
                      <Image
                        src="/icons/search.svg"
                        width={22}
                        height={22}
                        alt="search"
                        className="cursor-pointer opacity-70"
                      />
                    </button>
                  </div>

                  {/* Dropdown Results - Only for Shops */}
                  {searchType === "shops" && searchResults.length > 0 && (
                    <ul className="absolute bg-white rounded-xl mt-2 w-full max-h-64 overflow-y-auto z-50 border border-gray-200">
                      {searchResults.map((shop) => (
                        <li
                          key={shop.shop_id}
                          onClick={() => handleSelectShop(shop.shop_id)}
                          className="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0 transition-colors"
                        >
                          <div className="font-medium">{shop.shop_name}</div>
                        </li>
                      ))}
                    </ul>
                  )}

                  {/* Loading State */}
                  {loading && searchType === "shops" && (
                    <div className="absolute bg-white rounded-xl mt-2 w-full px-4 py-3 text-gray-500 border border-gray-200">
                      Searching...
                    </div>
                  )}

                  {/* No Results - Only for Shops */}
                  {!loading &&
                    searchType === "shops" &&
                    searchText.length >= 3 &&
                    searchResults.length === 0 && (
                      <div className="absolute bg-white rounded-xl mt-2 w-full px-4 py-3 text-gray-500 border border-gray-200">
                        No shops found
                      </div>
                    )}

                  {/* Product Search Hint */}
                  {searchType === "products" && searchText.length >= 3 && (
                    <div className="absolute bg-white rounded-xl mt-2 w-full px-4 py-3 text-gray-600 border border-gray-200">
                      Press Enter or click search icon to view products
                    </div>
                  )}
                </div>
              </form>
            </div>

            {/* Cart and sign in */}
            <div className="flex items-center gap-2 sm:gap-4">
              <button
                className="md:hidden p-2 rounded-full hover:bg-gray-100 transition-colors cursor-pointer"
                onClick={() => setShowSearch((prev) => !prev)}
              >
                <Image
                  src="/icons/search.svg"
                  width={22}
                  height={22}
                  alt="search-toggle"
                  className="opacity-70"
                />
              </button>

              {hasMounted && isLoggedIn ? (
                <Link
                  href="/profile"
                  className="rounded-full overflow-hidden ring-1 ring-gray-200 hover:ring-primary/40 transition-all"
                >
                  <Image
                    src="/icons/user.svg"
                    alt="profile"
                    width={24}
                    height={24}
                    className="rounded-full"
                  />
                </Link>
              ) : hasMounted ? (
                <Link
                  href="/signin"
                  className="text-sm font-medium text-gray-700 hover:text-primary transition-colors"
                >
                  Sign in
                </Link>
              ) : null}

              <Link
                className="relative cursor-pointer p-2 rounded-full hover:bg-gray-100 transition-colors"
                href={isLoggedIn ? "/cart" : "/signin"}
              >
                <Image
                  src="/icons/cart.svg"
                  width={22}
                  height={22}
                  alt="cart"
                />
                {cartItems?.length ? (
                  <span className="absolute top-0.5 right-0.5 bg-red-500 text-white text-[10px] font-semibold rounded-full h-4 w-4 flex items-center justify-center ring-2 ring-white">
                    {cartItems.length}
                  </span>
                ) : null}
              </Link>
            </div>
          </div>
        </div>

        {/* Quick links - Desktop */}
        <div className="hidden md:flex items-center gap-6 border-t border-gray-50 lg:mx-10 px-2 sm:px-4 h-10 text-sm">
          <Link href="/shops" className="font-medium text-gray-600 hover:text-primary transition-colors">
            All Shops
          </Link>
          <Link href="/top-shops" className="font-medium text-gray-600 hover:text-primary transition-colors">
            Top Shops
          </Link>
        </div>

        {/* Mobile search area */}
        {showSearch && (
          <div className="md:hidden bg-white px-4 py-3 border-t border-gray-100">
            <form onSubmit={handleSearchSubmit}>
              {/* Mobile Toggle */}
              <div className="flex items-center gap-2 mb-2">
                <button
                  type="button"
                  onClick={() => setSearchType("shops")}
                  className={`flex-1 px-3 py-1.5 rounded-full text-sm font-medium transition-colors cursor-pointer ${searchType === "shops"
                      ? "bg-primary text-white"
                      : "bg-gray-100 text-gray-600"
                    }`}
                >
                  Shops
                </button>
                <button
                  type="button"
                  onClick={() => setSearchType("products")}
                  className={`flex-1 px-3 py-1.5 rounded-full text-sm font-medium transition-colors cursor-pointer ${searchType === "products"
                      ? "bg-primary text-white"
                      : "bg-gray-100 text-gray-600"
                    }`}
                >
                  Products
                </button>
              </div>

              <div className="relative">
                <input
                  type="text"
                  placeholder={
                    searchType === "shops" ? "Search Shops" : "Search Products"
                  }
                  value={searchText}
                  onChange={(e) => handleSearch(e.target.value)}
                  className="w-full border border-gray-200 bg-gray-50/60 rounded-full px-4 py-2 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors"
                />

                {searchType === "shops" && searchResults.length > 0 && (
                  <ul className="absolute bg-white rounded-xl mt-2 w-full max-h-64 overflow-y-auto z-50 border border-gray-200">
                    {searchResults.map((shop) => (
                      <li
                        key={shop.shop_id}
                        onClick={() => handleSelectShop(shop.shop_id)}
                        className="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                      >
                        {shop.shop_name}
                      </li>
                    ))}
                  </ul>
                )}

                {loading && searchType === "shops" && (
                  <div className="absolute bg-white rounded-xl mt-2 w-full px-4 py-3 text-gray-500 border border-gray-200">
                    Searching...
                  </div>
                )}

                {!loading &&
                  searchType === "shops" &&
                  searchText.length >= 3 &&
                  searchResults.length === 0 && (
                    <div className="absolute bg-white rounded-xl mt-2 w-full px-4 py-3 text-gray-500 border border-gray-200">
                      No shops found
                    </div>
                  )}

                {searchType === "products" && searchText.length >= 3 && (
                  <div className="absolute bg-white rounded-xl mt-2 w-full px-4 py-3 text-gray-600 text-sm border border-gray-200">
                    Tap to search products
                  </div>
                )}
              </div>
            </form>
          </div>
        )}
      </nav>
    </>
  );
}