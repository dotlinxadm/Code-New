import LegalPageLayout from "@/components/LegalPageLayout";

export const metadata = {
  title: "About Us",
  description:
    "Learn about Moving Bazaar, a Dotlinx General Trading platform connecting UAE shoppers with local sellers across Dubai and Abu Dhabi.",
};

export default function AboutUs() {
  return (
    <LegalPageLayout title="About Us">
      <div className="text-left">
        {/* Intro Paragraph */}
        <p className="text-gray-700 mb-8 leading-relaxed">
          MovingBazaar.com is an entity of <strong>Dotlinx General Trading</strong>, 
          headquartered in Abu Dhabi. We are committed to revolutionizing online 
          shopping in the UAE by connecting sellers and customers through a 
          seamless platform.
        </p>

        {/* Section 1 */}
        <h2 className="text-2xl font-semibold text-gray-800 mb-4">
          Personalized E-commerce Website
        </h2>
        <ul className="list-disc pl-6 mb-8 text-gray-700 space-y-2">
          <li>
            You receive a dedicated e-commerce website with a unique URL for marketing your products.
          </li>
          <li>
            Your company name is prominently displayed on the MovingBazaar.com homepage, giving you visibility and credibility.
          </li>
        </ul>

        {/* Section 2 */}
        <h2 className="text-2xl font-semibold text-gray-800 mb-4">
          Customer-Friendly Interface
        </h2>
        <ul className="list-disc pl-6 mb-8 text-gray-700 space-y-2">
          <li>
            Customers can browse and order products directly from your personalized website, just like any other e-commerce platform.
          </li>
        </ul>

        {/* Section 3 */}
        <h2 className="text-2xl font-semibold text-gray-800 mb-4">
          Streamlined Delivery Process
        </h2>
        <ul className="list-disc pl-6 mb-8 text-gray-700 space-y-2">
          <li>
            Orders are delivered to customers daily at scheduled times.
          </li>
          <li>
            If an order is placed after the cut-off time, it will be delivered the next day.
          </li>
        </ul>

        {/* Marketplace CTA */}
        <p className="text-gray-700 mb-6">
          Join our marketplace and expand your reach without the hassle of building a separate website. 
          Our robust delivery network ensures your products reach customers on time, every time.
        </p>

        {/* Customer Promise */}
        <p className="text-gray-700 mb-8">
          Customers can browse, shop, and have their orders delivered to their 
          doorstep at their preferred time – anywhere across the UAE.
        </p>

        {/* Closing */}
        <p className="text-gray-700">
          We strive for excellence by ensuring timely delivery and providing an 
          unmatched shopping experience. Our dedicated team works tirelessly to 
          guarantee customer satisfaction and support sellers in growing their businesses.
        </p>
      </div>
    </LegalPageLayout>
  );
}
