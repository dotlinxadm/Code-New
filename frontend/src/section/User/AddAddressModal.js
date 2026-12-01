"use client";

import { useState } from "react";
import { addAddress } from "@/services/userService";
import { toast } from "react-toastify";
import MapModal from "@/section/User/MapModal"; // assuming you already have it
import { MapPin } from "lucide-react";
import Modal from "@/components/ui/Modal";
import Button from "@/components/ui/Button";

const AddAddressModal = ({ onClose, refreshAddresses }) => {
    const [form, setForm] = useState({
        title: "",
        phone: "",
        address: "",
        city: "",
        whatsapp: "",
        latitude: "",
        longitude: "",
    });
    const [showMap, setShowMap] = useState(false);
    const [loading, setLoading] = useState(false);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const submitAddress = async (e) => {
        e.preventDefault();
        setLoading(true);

        const payload = {
            address_id: 0, // always 0 for adding
            address_name: form.title,
            address: form.address,
            landmark: "",
            latitude: form.latitude,
            longitude: form.longitude,
            user_mobile: form.phone,
            user_alternate_number: form.whatsapp,
            city_id: form.city === "Dubai" ? 1 : form.city === "Abu Dhabi" ? 2 : "",
        };

        try {
            const { status, response } = await addAddress(payload);
            if (status) {
                toast.success("Address added!");
                refreshAddresses();
                onClose();
            } else {
                toast.error("Failed to add address");
            }
        } catch (err) {
            toast.error("Something went wrong");
        } finally {
            setLoading(false);
        }
    };

    return (
        <Modal isOpen onClose={onClose} panelClassName="max-w-lg p-6">
            <h2 className="text-lg font-bold text-gray-900 mb-6">Add Address</h2>
            <form onSubmit={submitAddress} className="space-y-4">
                <div>
                    <label className="block text-sm mb-1 text-gray-600">Title</label>
                    <input
                        name="title"
                        value={form.title}
                        onChange={handleChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                    />
                </div>
                <div>
                    <label className="block text-sm mb-1 text-gray-600">Phone Number</label>
                    <input
                        name="phone"
                        value={form.phone}
                        onChange={handleChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                    />
                </div>
                <div>
                    <label className="block text-sm mb-1 text-gray-600">City</label>
                    <select
                        name="city"
                        value={form.city}
                        onChange={handleChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                    >
                        <option value="">Select a city</option>
                        <option value="Dubai">Dubai</option>
                        <option value="Abu Dhabi">Abu Dhabi</option>
                    </select>
                </div>
                <div>
                    <label className="block text-sm mb-1 text-gray-600">WhatsApp Number</label>
                    <input
                        name="whatsapp"
                        value={form.whatsapp}
                        onChange={handleChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                    />
                </div>
                <div>
                    <label className="text-sm mb-1 flex items-center gap-2 text-gray-600">
                        Address
                        <button
                            type="button"
                            onClick={() => setShowMap(true)}
                            className="text-primary hover:text-secondary cursor-pointer"
                            title="Pick from map"
                        >
                            <MapPin className="w-4 h-4" />
                        </button>
                    </label>
                    <input
                        name="address"
                        value={form.address}
                        onChange={handleChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                    />
                </div>
                <div className="flex justify-end gap-3">
                    <Button type="button" variant="outline" onClick={onClose}>
                        Cancel
                    </Button>
                    <Button type="submit" variant="primary" loading={loading}>
                        Save
                    </Button>
                </div>
            </form>

            {showMap && (
                <MapModal
                    onClose={() => setShowMap(false)}
                    onSelect={({ address, latitude, longitude }) =>
                        setForm((prev) => ({
                            ...prev,
                            address,
                            latitude,
                            longitude,
                        }))
                    }
                />
            )}
        </Modal>
    );
};

export default AddAddressModal;
