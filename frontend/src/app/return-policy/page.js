import LegalPageLayout from "@/components/LegalPageLayout";

export const metadata = {
  title: "Refund Policy",
  description: "Learn about Moving Bazaar's return and refund policy for online orders.",
};

export default function RefundPolicy() {
  return (
    <LegalPageLayout title="Refund Policy">
      <div className="prose prose-lg max-w-none">
        <div className="bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg p-4 mb-6">
          <p className="font-semibold text-gray-900">
            We accept returns within 7 days of receipt, only if their delivery
            packaging has not been opened or the products are damaged or wrong
            product. Please notify us and return the box in its original
            packaging. In such instances, we will endeavor to send you another
            or refund the payment.
          </p>
        </div>

        <div className="space-y-6 text-gray-700">
          <section>
            <p>
              We can only accept returns of products that have not been tampered
              with, are sealed and remain in the original packaging. If all
              these conditions are met, please ship your products back to us
              using a registered courier service and we will issue a full
              refund. Please note that we reserve the right to refuse any
              returned shipments if the product has been used or tampered with.
              Shipping & Handling fees are non-refundable.
            </p>
          </section>
        </div>
      </div>
    </LegalPageLayout>
  );
}
