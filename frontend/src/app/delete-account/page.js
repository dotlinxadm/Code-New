import LegalPageLayout from "@/components/LegalPageLayout";

export const metadata = {
  title: "Delete Your Account",
  description: "Learn how to request deletion of your Moving Bazaar account and associated data.",
};

export default function DeleteAccount() {
  return (
    <LegalPageLayout
      title="Delete Your Account"
      subtitle="Moving Bazaar (developed by Dotlinx General Trading)"
    >
      <div className="prose prose-lg max-w-none text-gray-700">
        <div className="mb-6">
          <p>
            If you would like to delete your Moving Bazaar account and associated
            data, you can request this at any time by contacting our support
            team. This page explains how to submit a request and what happens
            to your data afterwards.
          </p>
        </div>

        <section className="mb-6">
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            How to request account deletion
          </h2>
          <ol className="list-decimal pl-6 space-y-2">
            <li>
              Send an email to{" "}
              <a
                href="mailto:contact@movingbazaar.com"
                className="text-primary underline"
              >
                contact@movingbazaar.com
              </a>{" "}
              from the email address or phone number registered on your
              account, with the subject line &quot;Account Deletion Request&quot;.
            </li>
            <li>
              Include the mobile number registered with your Moving Bazaar
              account so we can locate and verify your account.
            </li>
            <li>
              Our support team will verify your request and confirm once your
              account has been deleted, typically within 7 business days.
            </li>
          </ol>
        </section>

        <section className="mb-6">
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            Data that is deleted
          </h2>
          <p>Once your request is processed, the following data is permanently deleted:</p>
          <ul className="list-disc pl-6 space-y-2">
            <li>Your profile information (name, mobile number, alternate mobile number)</li>
            <li>Saved delivery addresses</li>
            <li>Cart contents and saved preferences</li>
            <li>Push notification/device tokens and login sessions</li>
            <li>Wallet, scratch card, and referral data associated with your account</li>
          </ul>
        </section>

        <section className="mb-6">
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            Data that is retained
          </h2>
          <p>
            We retain your order and transaction history (including order
            details, payment amounts, and delivery records) for{" "}
            <strong>90 days</strong> after your account is deleted. This
            information is kept solely for legal, tax, accounting, and dispute
            resolution purposes, and is not used for any other purpose during
            this period. After 90 days, this data is also permanently deleted,
            unless we are required by law to retain it for longer.
          </p>
        </section>

        <section>
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">Questions</h2>
          <p>
            If you have any questions about this process or your data, please
            contact us at{" "}
            <a
              href="mailto:contact@movingbazaar.com"
              className="text-blue-600 underline"
            >
              contact@movingbazaar.com
            </a>{" "}
            or refer to our{" "}
            <a href="/privacy-policy" className="text-blue-600 underline">
              Privacy Policy
            </a>
            .
          </p>
        </section>
      </div>
    </LegalPageLayout>
  );
}
