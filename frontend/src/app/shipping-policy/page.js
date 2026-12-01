import LegalPageLayout from "@/components/LegalPageLayout";

export const metadata = {
  title: "Shipping Policy",
  description: "Learn about Moving Bazaar's delivery and shipping policy across the UAE.",
};

export default function ShippingPolicy() {
  return (
    <LegalPageLayout title="Shipping Policy">
      <div className="prose prose-lg max-w-none text-gray-700">
        <section className="mb-8">
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            ORDER PLACEMENT / CONTRACTUAL RELATIONSHIP
          </h2>
          <p className="mb-4">
            By placing an order through the application or the website, the User
            confirms the accuracy of all the information he/she provides. Orders
            are confirmed to the User within Service interface. No contractual
            relationship exists between User and MOVINGBAZAAR.COM.
            MOVINGBAZAAR.COM may decide for any reason whatsoever to not accept
            an order and to refuse to perform it. User may schedule the order
            for a selected time, date, week or month as per availability of
            Service.
          </p>
        </section>

        <section className="mb-8">
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            DELIVERY/ SHIPPING POLICY
          </h2>

          <div className="space-y-6">
            <div>
              <h3 className="text-xl font-semibold text-gray-900 mb-2">
                1) Delivery of Goods, Groceries, Sweets, fashion products, gift
                items
              </h3>
              <p>
                Goods will be delivered directly to the delivery address
                specified by the User. Deliveries are performed either by the
                Shop personal delivery service, by a delivery partner, or by
                MOVINGBAZAAR.COM delivery team, depending on the nature of the
                goods and the delivery location. Goods will be delivered to the
                front door of private residences (as far as accessible) and to
                the reception desk of business Users.
              </p>
            </div>

            <div>
              <h3 className="text-xl font-semibold text-gray-900 mb-2">
                2) Delivery location and fees.
              </h3>
              <p>
                We deliver our Products to whole over in UAE. Delivery shall be
                in a day or as per the published schedule in the site. Delivery
                Fees will be a Flat Rate of AED 10 or will be mentioned on the
                checkout page depending on the weight and location. Avoid any
                delivery delay by providing your full address along with your
                contact details.
              </p>
            </div>

            <div>
              <h3 className="text-xl font-semibold text-gray-900 mb-2">
                3) Delivery times and adherence to delivery periods
              </h3>
              <p>
                MOVINGBAZAAR.COM wishes to deliver Foodstuffs daily or as
                scheduled. MOVINGBAZAAR.COM does not and cannot guarantee that
                the delivery time frames will be met as there may be factors
                outside of MOVINGBAZAAR.COM control that may result in early or
                delayed deliveries. You agree that MOVINGBAZAAR.COM shall not be
                liable for any deliveries made outside the expected delivery
                time frame.
              </p>
            </div>

            <div>
              <h3 className="text-xl font-semibold text-gray-900 mb-2">
                4) Delivery Receipt
              </h3>
              <p>
                The shop holds the responsibility to provide the user with the
                receipt upon delivery.
              </p>
            </div>
          </div>
        </section>

        <section className="mb-8">
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            PAYMENT CONFIRMATION (for Services)
          </h2>
          <p>
            Once the payment is made, the confirmation notice will be sent to
            the client via email within 24 hours of receipt of payment.
          </p>
        </section>

        <section>
          <h2 className="text-2xl font-semibold text-gray-900 mb-4">
            CANCELLATION OF DELIVERY
          </h2>
          <p className="mb-4">
            If, for reasons beyond MOVINGBAZAAR.COM&apos;s control - such as an
            incorrect delivery address, the recipient&apos;s absence, lack of an
            access permit, bad weather conditions, or similar, it should prove
            impossible or possible only with great difficulty, to carry-out the
            delivery successfully, MOVINGBAZAAR.COM is entitled to cancel the
            User&apos;s order. In this event, the User is not entitled to
            compensation or pecuniary of in kind, however; in case of online
            payment, the refund will be initiated by MOVINGBAZAAR.COM at the
            soonest possible post the cancellation of the order, it is the
            responsibility of the bank to transfer the amount to the users
            account, which takes approximately 5-7 working days.
          </p>
          <p>
            Customer can cancel their order within 24 hours; refunds will be
            made back to the payment solution used initially by the customer
            which takes approximately 5-7 working days.
          </p>
        </section>
      </div>
    </LegalPageLayout>
  );
}
