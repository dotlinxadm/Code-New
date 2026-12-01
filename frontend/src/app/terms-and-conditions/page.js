import LegalPageLayout from "@/components/LegalPageLayout";

export const metadata = {
  title: "Terms and Conditions",
  description: "Read the terms and conditions for using the Moving Bazaar website and services.",
};

export default function TermsAndConditions() {
  return (
    <LegalPageLayout title="Terms and Conditions">
      <div className="prose prose-lg max-w-none text-gray-700">
        <p className="mb-4">
          DOTLINX General Trading LLC-OPC (&quot;DOTLINX&quot;) maintains the MOVINGBAZAAR.com Website (&quot;Site&quot;). 
          The following are the terms of use that govern use of the Site (&quot;Terms of Use&quot;). 
          By using the Site you expressly agree to be bound by these Terms of Use and the 
          MOVINGBAZAAR.com privacy policy and to follow these Terms of Use and all applicable 
          laws and regulations governing use of the Site.
        </p>

        <div className="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
          <p className="font-semibold">
            DOTLINX reserves the right to change these Terms of Use at any time, effective immediately 
            upon posting on the Site. Please check this page of the Site periodically. We will note 
            when there are updates to the Terms of Use at the bottom of the Terms of Use. If you 
            violate these Terms of Use, DOTLINX may terminate your use of the Site, bar you from 
            future use of the Site, and/or take appropriate legal action against you.
          </p>
        </div>

        <h2 className="text-2xl font-semibold text-gray-900 mt-8 mb-4">LIMITED LICENSE</h2>
        <p className="mb-4">
          You are granted a limited, non-exclusive, revocable and non-transferable license to utilize 
          and access the Site pursuant to the requirements and restrictions of these Terms of Use. 
          DOTLINX may change, suspend, or discontinue any aspect of the Site at any time. DOTLINX 
          may also, without notice or liability, impose limits on certain features and services or 
          restrict your access to all or portions of the Site.
        </p>

        <div className="space-y-6">
          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">1. SITE OPERATION</h3>
            <p>
              United Arab Emirates is our Country of Domicile. DOTLINX controls this Site from the U.A.E. 
              DOTLINX makes no representation that this Site is appropriate for use in other locations. 
              If you use this Site from other locations you are responsible for ensuring compliance with 
              local laws. You may not use, export or re-export any materials from this Site in violation 
              of any applicable laws or regulations, including, but not limited to any U.A.E export laws 
              and regulations.
            </p>
          </section>

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">2. APPLICABLE LAW</h3>
            <p>
              The Laws of the United Arab Emirates shall govern the use of the Site and the Terms of Use, 
              without regards to conflict of laws principals. All disputes arising in connection therewith 
              shall be heard only by a court of competent jurisdiction in U.A.E.
            </p>
          </section>

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">3. MULTI-CURRENCY PRICED TRANSACTION</h3>
            <p>
              The displayed price and currency selected by you, will be the same price and currency 
              charged to the Card and printed on the Transaction Receipt.
            </p>
          </section>

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">4. PURCHASES</h3>
            <p>
              DOTLINX accepts payment by Visa or Mastercard debit and credit cards in AED for its products 
              and services. All online purchases are also governed by the terms and conditions of respective 
              merchant service providers. Please review respective merchant service provider&apos;s user agreement 
              and privacy policy before entering any transaction. Interpretation. These Terms of Use supersede 
              all other written and oral communications or agreements with regard to the subject matters 
              discussed in these Terms of Use. A waiver or modification of these Terms of Use will only be 
              effective if made in writing signed by an authorized officer of DOTLINX. All refunds will be 
              made onto the original mode of payment.
            </p>
          </section>

          {/* Continue with other sections in the same pattern */}

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">5. OFFICE FOREIGN ASSETS CONTROL (OFAC) SANCTIONED COUNTRIES</h3>
            <p>
              DOTLINX will not trade with or provide any services to individuals and companies owned or 
              controlled by, or acting for or on behalf of, OFAC targeted countries AND individuals, 
              groups, and entities, such as terrorists and narcotics traffickers designated under the 
              OFAC programs that are not country specific.
            </p>
          </section>

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">6. REPRESENTATIONS BY YOU</h3>
            <p>
              By visiting the Site, you represent, warrant and covenant that (a) you are at least 18 years old; 
              (b) that all materials of any kind submitted by you to DOTLINX through the Site or for inclusion 
              on the Site will not plagiarize, violate or infringe upon the rights of any third-party including 
              trade secret, copyright, trademark, trade dress, privacy, patent, or other personal or proprietary 
              rights. The customer using the website who are Minor /under the age of 18 shall not register as a 
              User of the website and shall not transact on or use the website.
            </p>
          </section>

          {/* Add all remaining sections following the same pattern */}

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">DISCLAIMER OF WARRANTY, LIMITATION OF DAMAGES</h3>
            <p className="mb-4">
              DOTLINX MAKES NO WARRANTY OR REPRESENTATION OF ANY KIND, EITHER EXPRESS OR IMPLIED, INCLUDING 
              BUT NOT LIMITED PARTICULAR TO WARRANTY OF TITLE OR NON-INFRINGEMENT OR IMPLIED WARRANTY OF 
              MERCHANTABILITY, FITNESS FOR A PURPOSE, NON-INFRINGEMENT OR OTHER VIOLATION OF RIGHTS IN 
              RELATION TO THE AVAILABILITY, ACCURACY, VALIDITY, RELIABILITY OR CONTENT OF THESE PAGES AND/OR 
              THE SITE.
            </p>
            <p>
              DOTLINX ALSO DOES NOT MAKE ANY REPRESENTATION OR WARRANTY REGARDING THE ACCURACY OR RELIABILITY 
              OF ANY ADVICE, OPINION, STATEMENT OR OTHER INFORMATION THAT IS SUBMITTED, DISPLAYED OR UPLOADED 
              THROUGH THE SITE BY ANY USER. DOTLINX SHALL NOT BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, 
              SPECIAL OR CONSEQUENTIAL DAMAGES, LOST PROFITS OR FOR BUSINESS INTERRUPTION ARISING OUT OF THE 
              USE OF OR INABILITY TO USE THIS SITE, EVEN IF DOTLINX HAS BEEN ADVISED OF THE POSSIBILITY OF 
              SUCH DAMAGES.
            </p>
          </section>

          <section>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">SEVERABILITY</h3>
            <p>
              If any provision of the Terms of Use is held to be invalid, void or unenforceable, the remaining 
              provisions shall nevertheless continue in full force and effect.
            </p>
            <p className="mt-2">
              Headings & section titles in this Agreement are for convenience and do not define, limit, or 
              extend any provision of this Agreement.
            </p>
          </section>
        </div>
      </div>
    </LegalPageLayout>
  );
}