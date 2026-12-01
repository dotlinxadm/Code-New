import Link from "next/link";
import Image from "next/image";

const FOOTER_LINKS = [
  { href: "/return-policy", label: "Return policy" },
  { href: "/shipping-policy", label: "Shipping policy" },
  { href: "/terms-and-conditions", label: "Terms & Conditions" },
  { href: "/privacy-policy", label: "Privacy policy" },
  { href: "/about-us", label: "About us" },
  { href: "/delete-account", label: "Delete account" },
];

const SOCIAL_LINKS = [
  { href: "https://www.instagram.com/wemovingbazaar/", icon: "instagram", size: 18 },
  { href: "https://x.com/movingbazaar", icon: "twitter", size: 18 },
  { href: "https://www.facebook.com/wemovingbazaar/", icon: "facebook", size: 16 },
  { href: "https://www.linkedin.com/company/moving-bazaar/", icon: "linkedin", size: 18 },
];

export default function Footer() {
  return (
    <footer className="bg-gray-950">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div className="grid grid-cols-1 gap-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
          <div>
            <div className="brightness-0 invert w-fit">
              <Image src={"/icons/logo.svg"} alt="Moving Bazaar" width={190} height={27} />
            </div>
            <ul className="mt-6 space-y-4 text-sm">
              <li className="flex items-start gap-3">
                <Image
                  src={"/icons/Footer/location.svg"}
                  width={18}
                  height={18}
                  alt=""
                  className="mt-0.5 flex-shrink-0 brightness-0 invert opacity-50"
                />
                <div className="text-gray-400 leading-relaxed">
                  1st floor Al bonian building, Al Quoz 3, 12 Street, Al Quoz
                  Community, Dubai, U.A.E
                </div>
              </li>

              <li className="flex items-center gap-3">
                <Image
                  src={"/icons/Footer/phone.svg"}
                  width={18}
                  height={18}
                  alt=""
                  className="flex-shrink-0 brightness-0 invert opacity-50"
                />
                <a href="tel:+971508600250" className="text-gray-400 hover:text-white transition-colors">
                  +971 50 8600250
                </a>
              </li>

              <li className="flex items-center gap-3">
                <Image
                  src={"/icons/Footer/mail.svg"}
                  width={18}
                  height={18}
                  alt=""
                  className="flex-shrink-0 brightness-0 invert opacity-50"
                />
                <a href="mailto:contact@movingbazaar.com" className="text-gray-400 hover:text-white transition-colors">
                  contact@movingbazaar.com
                </a>
              </li>
            </ul>
          </div>

          <div>
            <p className="text-xs font-semibold uppercase tracking-wider text-gray-500">Useful Links</p>
            <ul className="mt-5 space-y-3 text-sm">
              {FOOTER_LINKS.map((link) => (
                <li key={link.href}>
                  <Link href={link.href} className="text-gray-400 hover:text-white transition-colors">
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <p className="text-xs font-semibold uppercase tracking-wider text-gray-500">Social Media</p>
            <div className="flex items-center gap-3 mt-5">
              {SOCIAL_LINKS.map(({ href, icon, size }) => (
                <a
                  key={icon}
                  href={href}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors"
                >
                  <Image
                    src={`/icons/Footer/${icon}.svg`}
                    alt={icon}
                    width={size}
                    height={size}
                    className="brightness-0 invert"
                  />
                </a>
              ))}
            </div>
          </div>

          <div>
            <p className="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-5">Download App</p>
            <Link
              href={"https://play.google.com/store/apps/details?id=com.movingbazaar.customer&pcampaignid=web_share"}
              className="flex items-center gap-3 border border-white/10 justify-center py-3.5 rounded-xl bg-white/5 hover:bg-white/10 transition-colors w-full max-w-xs"
            >
              <Image src={"/icons/Footer/play-store.svg"} alt="play-store" width={20} height={20} className="brightness-0 invert" />
              <div className="font-medium text-sm text-white">Get it on Play Store</div>
            </Link>
            <Link
              href={"https://apps.apple.com/in/app/moving-bazaar/id6752797749"}
              className="flex items-center gap-3 border border-white/10 justify-center py-3.5 rounded-xl bg-white/5 hover:bg-white/10 transition-colors w-full max-w-xs mt-3"
            >
              <Image src={"/icons/Footer/app-store.svg"} alt="app-store" width={20} height={20} className="brightness-0 invert" />
              <div className="font-medium text-sm text-white">Get it on App Store</div>
            </Link>
          </div>
        </div>

        <div className="border-t border-white/10 mt-12 pt-6 flex flex-col md:flex-row justify-center items-center gap-4 text-sm text-gray-500">
          <div>
            © 2025{" "}
            <Link
              href="https://dotlinx.com/"
              target="_blank"
              rel="noopener noreferrer"
              className="hover:text-gray-300 transition-colors"
            >
              Dotlinx
            </Link>
            . All rights reserved.
          </div>
        </div>
      </div>
    </footer>
  );
}
