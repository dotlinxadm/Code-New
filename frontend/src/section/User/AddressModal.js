import React, { useState, useEffect } from "react";
import { MapPin } from "lucide-react";

export default function AddressModal({
  open,
  onClose,
  onSubmit,
  initialData = {},
  loading = false,
  showMap,
  setShowMap,
  MapModal,
}) {
  const [form, setForm] = useState({
    id: null,
    title: "",
    phone: "",
    address: "",
    city: "",
    whatsapp: "",
    ...initialData,
  });

  useEffect(() => {
    setForm({
      id: null,
      title: "",
      phone: "",
      address: "",
      city: "",
      whatsapp: "",
      ...initialData,
    });
  }, [initialData, open]);

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  if (!open) return null;

  return (
    <div className="fixed inset-0 bg-black/30 z-50 flex items-center justify-center">
      <div className="bg-white border border-gray-100 p-6 rounded-lg w-[90%] max-w-md relative">
        <button
          className="absolute top-2 right-2 text-gray-400 hover:text-gray-700"
          onClick={onClose}
        >
          ×
        </button>
        <h2 className="text-xl font-semibold mb-6">
          {form.id ? "Edit Address" : "Add Address"}
        </h2>
        <form
          onSubmit={(e) => {
            e.preventDefault();
            onSubmit(form);
          }}
          className="space-y-4"
        >
          <div>
            <label className="block text-sm mb-1">Title</label>
            <input
              name="title"
              value={form.title}
              onChange={handleChange}
              className="w-full border border-gray-300 rounded px-3 py-2"
              required
            />
          </div>
          <div>
            <label className="block text-sm mb-1">Phone Number</label>
            <input
              name="phone"
              value={form.phone}
              onChange={handleChange}
              className="w-full border border-gray-300 rounded px-3 py-2 min-w-[300px]"
              required
            />
          </div>
          <div>
            <label className="block text-sm mb-1">City</label>
            <select
              name="city"
              value={form.city}
              onChange={handleChange}
              className="w-full border border-gray-300 rounded px-3 py-2"
              required
            >
              <option value="">Select a city</option>
              <option value="Dubai">Dubai</option>
              <option value="Abu Dhabi">Abu Dhabi</option>
            </select>
          </div>
          <div>
            <label className="block text-sm mb-1">WhatsApp Number</label>
            <input
              name="whatsapp"
              value={form.whatsapp}
              onChange={handleChange}
              className="w-full border border-gray-300 rounded px-3 py-2"
            />
          </div>
          <div>
            <label className="text-sm mb-1 flex items-center gap-2">
              Address
              <button
                type="button"
                onClick={() => setShowMap(true)}
                className="text-blue-500 hover:text-blue-700"
                title="Pick from map"
              >
                <MapPin className="w-4 h-4" />
              </button>
            </label>
            <input
              name="address"
              value={form.address}
              onChange={handleChange}
              className="w-full border border-gray-300 rounded px-3 py-2"
              required
            />
          </div>
          <div className="flex gap-4">
            <button
              type="submit"
              disabled={loading}
              className="bg-primary text-white px-6 py-2 rounded hover:bg-secondary"
            >
              {loading ? "Saving..." : "Save"}
            </button>
            <button
              type="button"
              onClick={onClose}
              className="border border-gray-400 px-6 py-2 rounded text-gray-700 hover:bg-gray-100"
            >
              Cancel
            </button>
          </div>
        </form>
        {showMap && MapModal}
      </div>
    </div>
  );
}

{/* <AddressModal
  open={addressModalOpen}
  onClose={() => setAddressModalOpen(false)}
  onSubmit={submitAddress}
  initialData={addressInitialData}
  loading={loading}
  showMap={showMap}
  setShowMap={setShowMap}
  MapModal={
    showMap && (
      <MapModal
        onClose={() => setShowMap(false)}
        onSelect={({ address, latitude, longitude }) =>
          setAddressInitialData((prev) => ({
            ...prev,
            address,
            latitude,
            longitude,
          }))
        }
      />
    )
  }
/> */}