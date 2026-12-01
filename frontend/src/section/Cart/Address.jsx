"use client";

import { useState, useEffect } from "react";
import { CheckCircle2, Circle, Plus } from "lucide-react";
import { fetchAddress } from "@/services/userService";
import AddAddressModal from "@/section/User/AddAddressModal";

const Address = ({ selectedAddressId, setSelectedAddressId }) => {
  const [addressess, setAddresses] = useState([]);
  const [showAddModal, setShowAddModal] = useState(false);

  const getUserAddress = async () => {
    const { status, data } = await fetchAddress();
    if (status) {
      setAddresses(data?.length ? data : []);
      setSelectedAddressId(data?.length ? data[0]?.user_address_id : null);
    } else {
      setAddresses([]);
    }
  };

  useEffect(() => {
    getUserAddress();
  }, []);

  return (
    <div className="bg-white border border-gray-100 rounded-2xl px-5 sm:px-6 py-6 sm:py-8">
      <div className="flex items-center justify-between mb-6">
        <div className="text-lg font-bold text-gray-900">Shipping Address</div>
      </div>
      <div className="flex flex-col gap-3">
        {addressess?.length
          ? addressess.map((adrs) => {
              const isSelected = selectedAddressId === adrs.user_address_id;

              return (
                <div
                  key={adrs.user_address_id}
                  className={`border rounded-xl p-4 cursor-pointer transition-colors ${
                    isSelected
                      ? "border-primary bg-primary/5"
                      : "border-gray-200 hover:border-gray-300"
                  }`}
                  onClick={() => setSelectedAddressId(adrs.user_address_id)}
                >
                  <div className="flex items-start gap-3">
                    {isSelected ? (
                      <CheckCircle2 size={20} className="text-primary flex-shrink-0 mt-0.5" />
                    ) : (
                      <Circle size={20} className="text-gray-300 flex-shrink-0 mt-0.5" />
                    )}
                    <div>
                      <div className="font-medium text-gray-900">{adrs?.user_address_name}</div>
                      <div className="text-gray-500 text-sm my-1">
                        {adrs?.user_address_details}
                      </div>
                      <div className="text-gray-500 text-sm">
                        PH: {adrs?.user_mobile}
                      </div>
                    </div>
                  </div>
                </div>
              );
            })
          : (
            <div className="text-center py-8 border border-dashed border-gray-200 rounded-xl bg-gray-50">
              <p className="text-gray-500 mb-2">No address found.</p>
            </div>
          )}
        <button
          type="button"
          className="flex items-center justify-center gap-2 border border-dashed border-gray-300 rounded-xl p-4 text-primary font-medium hover:border-primary hover:bg-primary/5 transition-colors cursor-pointer"
          onClick={() => setShowAddModal(true)}
        >
          <Plus size={18} />
          Add New Address
        </button>
      </div>
      {showAddModal && (
        <AddAddressModal
          onClose={() => setShowAddModal(false)}
          refreshAddresses={getUserAddress}
        />
      )}
    </div>
  );
};

export default Address;
