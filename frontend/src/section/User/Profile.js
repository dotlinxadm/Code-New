"use client";

import { useEffect, useState, useRef } from "react";
import { Pencil, Trash2, MapPin, User, LogOut } from "lucide-react";
import Cookies from "js-cookie";
import { fetchUserInfo, fetchAddress, updateUserInfo, addAddress, deleteUserAddress, fetchOrders, fetchSingleOrders } from "@/services/userService";
import { toast, ToastContainer } from "react-toastify";
import {
  GoogleMap,
  Marker,
  useLoadScript,
  Autocomplete
} from "@react-google-maps/api";
import { useRouter } from "next/navigation";
import Button from "@/components/ui/Button";
import Modal from "@/components/ui/Modal";
import { getStatusToneClasses } from "@/components/ui/Badge";

export default function Profile({ token }) {
  const router = useRouter();
  const [activeTab, setActiveTab] = useState("account");
  const [loading, setLoading] = useState(false);
  const [errors, setErrors] = useState({});
  const [account, setAccount] = useState({
    user_name: "",
    user_phone_number: "",
    user_alternate_number: "",
  });
  const [addresses, setAddresses] = useState([]);
  const [orders, setOrders] = useState([]);
  const [selectedOrderId, setSelectedOrderId] = useState(null);
  const [singleOrder, setSingleOrder] = useState(null);
  const [showMap, setShowMap] = useState(false);
  const mapOrderStatusToStep = {
    placed: 0,
    shipped: 1,
    "out for delivery": 2,
    delivered: 3
  };
  const currentStepIndex = mapOrderStatusToStep[singleOrder?.order_status?.toLowerCase()] ?? 0;

  const centerFromEnv = {
    lat: parseFloat(process.env.NEXT_PUBLIC_DEFAULT_LAT || "25.276987"),
    lng: parseFloat(process.env.NEXT_PUBLIC_DEFAULT_LNG || "55.296249")
  };

  const useMobileView = (breakpoint = 768) => {
    const [mobileView, setMobileView] = useState(false);

    useEffect(() => {
      const checkView = () => {
        setMobileView(window.innerWidth < breakpoint);
      };

      checkView(); // Initial check

      window.addEventListener("resize", checkView);
      return () => window.removeEventListener("resize", checkView);
    }, [breakpoint]);

    return mobileView;
  };

  const isMobile = useMobileView();

  const MapModal = ({ onClose, onSelect }) => {
    const { isLoaded } = useLoadScript({
      googleMapsApiKey: process.env.NEXT_PUBLIC_GOOGLE_API_KEY,
      libraries: ["places"],
    });

    const mapRef = useRef(null);
    const autoRef = useRef(null);

    const [center, setCenter] = useState(centerFromEnv);
    const [selectedAddress, setSelectedAddress] = useState("");
    const [markerPos, setMarkerPos] = useState(centerFromEnv);

    const handlePlaceChanged = () => {
      const place = autoRef.current.getPlace();
      if (place.geometry) {
        const newLoc = {
          lat: place.geometry.location.lat(),
          lng: place.geometry.location.lng(),
        };
        setCenter(newLoc);
        setMarkerPos(newLoc);
        setSelectedAddress(place.formatted_address || place.name);
      }
    };

    const handleMapClick = (e) => {
      const clickedLoc = {
        lat: e.latLng.lat(),
        lng: e.latLng.lng(),
      };
      setCenter(clickedLoc);
      setMarkerPos(clickedLoc);
      setSelectedAddress("");
    };

    const handleUseAddress = async () => {
      try {
        const res = await fetch(
          `https://maps.googleapis.com/maps/api/geocode/json?latlng=${markerPos.lat},${markerPos.lng}&key=${process.env.NEXT_PUBLIC_GOOGLE_API_KEY}`
        );
        const data = await res.json();
        const address = data.results?.[0]?.formatted_address || selectedAddress || "";

        onSelect({
          address,
          latitude: markerPos.lat,
          longitude: markerPos.lng,
        });
      } catch (err) {
        console.error("Failed to fetch address from coordinates", err);
      } finally {
        onClose();
      }
    };

    if (!isLoaded) return <p>Loading map...</p>;

    return (
      <Modal isOpen panelClassName="max-w-3xl p-4" showCloseButton onClose={onClose}>
        <h2 className="text-lg font-semibold mb-3 text-gray-900">Select Address</h2>

        <Autocomplete onLoad={(ref) => (autoRef.current = ref)} onPlaceChanged={handlePlaceChanged}>
          <input
            type="text"
            placeholder="Search for address"
            className="w-full border border-gray-300 rounded-lg px-3 py-2 mb-3 focus:outline-none focus:border-primary transition-colors"
          />
        </Autocomplete>

        <div className="relative h-[400px] w-full mb-4 rounded-xl overflow-hidden">
          <GoogleMap
            mapContainerStyle={{ width: "100%", height: "100%" }}
            center={center}
            zoom={15}
            onLoad={(map) => (mapRef.current = map)}
            onClick={handleMapClick}
            options={{ disableDefaultUI: false }}
          >
            <Marker position={markerPos} />
          </GoogleMap>
        </div>

        <div className="flex justify-end gap-3">
          <Button variant="outline" onClick={onClose}>
            Cancel
          </Button>
          <Button variant="primary" onClick={handleUseAddress}>
            Use This Address
          </Button>
        </div>
      </Modal>
    );
  };

  const cityNameToId = {
    "Dubai": 1,
    "Abu Dhabi": 2,
  };

  const getCityId = (name) => cityNameToId[name] ?? 0;

  const submitAddress = async (data) => {
    setLoading(true);

    const payload = {
      address_id: data.id ?? 0,
      address_name: data.title,
      address: data.address,
      landmark: "",
      latitude: data.latitude || "",
      longitude: data.longitude || "",
      user_mobile: data.phone,
      user_alternate_number: data.whatsapp,
      city_id: getCityId(data.city),
    };

    try {
      const { status, response } = await addAddress(payload);
      if (status) {
        toast.success(response?.message == "Address added" ? "Address updated!" : "Address added!");
        getUserAddress();
      } else {
        toast.error("Failed to save address");
      }
    } catch (err) {
      toast.error("Something went wrong");
    } finally {
      setLoading(false);
      setShowForm(false);
      setForm({
        id: null,
        title: "",
        phone: "",
        address: "",
        city: "",
        whatsapp: "",
      });
    }
  };

  const updateUser = async (account) => {
    let newErrors = {};
    if (!account?.user_name?.trim()) {
      newErrors.user_name = "Full Name is required";
    }
    setErrors(newErrors);
    if (Object.keys(newErrors).length > 0) {
      return;
    }
    const payload = {
      name: account?.user_name,
      mobile_number: account?.user_phone_number,
      user_alternate_number: account?.user_alternate_number,
      user_id: account?.user_id
    }
    setLoading(true);
    const { status, response } = await updateUserInfo(payload);
    if (status && response?.message == "Ok") {
      toast.success("Successfully updated")
    } else {
      toast.error("Update failed")
    }
    setLoading(false);
  };

  const getUserInfo = async () => {
    const { status, data } = await fetchUserInfo();
    console.log(data, 'data for the user info')
    if (status && data) {
      setAccount(data);
    } else {
      setAccount({
        user_name: "",
        user_phone_number: "",
        user_alternate_number: "",
      });
    }
  };

  useEffect(() => {
    if (activeTab == "account") {
      getUserInfo();
    } else if (activeTab === "address") {
      getUserAddress();
    } else if (activeTab === "orders") {
      getUserOrders();
    }

  }, [activeTab])

  const getUserAddress = async () => {
    const { status, data } = await fetchAddress();
    if (status) {
      setAddresses(data?.length ? data : []);
    } else {
      setAddresses([]);
    }
  };

  const getUserOrders = async () => {
    const { status, data } = await fetchOrders();
    console.log(status, data, 'status and data for the orders')
    if (status) {
      setOrders(data?.length ? data : []);
    } else {
      setOrders([]);
    }
  };

  const getSingleUserOrders = async (orderId) => {
    const { status, data } = await fetchSingleOrders({ order_id: orderId });
    if (status) {
      setSingleOrder(data);
    } else {
      setSingleOrder(null);
    }
  };

  const [confirmDelete, setConfirmDelete] = useState({
    open: false,
    addressId: null,
  });

  const deleteAddress = async (address_id) => {
    const payload = {
      address_id: `${address_id}`
    }
    const { status } = await deleteUserAddress(payload);
    if (status) {
      toast.success("Address deleted successfully")
      getUserAddress();
    } else {
      toast.error("Failed to delelte the address")
    }
  }


  const [form, setForm] = useState({
    id: null,
    title: "",
    phone: "",
    address: "",
    city: "",
    whatsapp: "",
  });
  const [showForm, setShowForm] = useState(false);
  const [editIndex, setEditIndex] = useState(null);

  const handleAccountChange = (e) => {
    setAccount({ ...account, [e.target.name]: e.target.value });
  };
  const handleAddressChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleEdit = (index) => {
    const addr = addresses[index];
    setForm({
      id: addr.address_id || addr.user_address_id || "",
      title: addr.address_name || addr.user_address_name || "",
      phone: addr.user_mobile || "",
      address: addr.address || addr.user_address_details || "",
      city: addr.city || addr.city_name || "",
      whatsapp: addr.user_alternate_number || "",
    });
    setEditIndex(index);
    setShowForm(true);
  };

  const getCountryCode = (num) => {
    if (!num) return process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971";
    if (num.startsWith("+971")) return "+971";
    if (num.startsWith("+91")) return "+91";
    return process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971";
  };

  const stripCountryCode = (num) => {
    if (!num) return "";
    return num.replace(/^(\+91|\+971)/, "");
  };

  return (
    <div className="flex flex-col md:flex-row bg-gray-50 w-full min-h-screen">
      <aside className="w-full md:w-64 bg-white md:border-r border-gray-100 p-6 flex flex-col items-center md:items-start">
        <div className="flex flex-col items-center mb-8">
          <div className="bg-primary/10 text-primary rounded-full w-14 h-14 flex items-center justify-center text-xl font-bold">
            {account?.user_name?.charAt(0) || <User size={22} />}
          </div>
          <p className="mt-2 font-semibold text-gray-900">{account?.user_name}</p>
        </div>
        <nav className="space-y-1.5 w-full text-sm">
          {['account', 'address', 'orders'].map((tab) => (
            <button
              key={tab}
              type="button"
              onClick={() => {
                if (tab === 'orders') {
                  router.push('/orders');
                  return;
                }
                setActiveTab(tab);
                setShowForm(false);
                setEditIndex(null);
              }}
              className={`w-full text-left px-3 py-2.5 rounded-lg cursor-pointer transition-colors ${activeTab === tab
                ? "bg-primary/10 text-primary font-semibold"
                : "text-gray-600 hover:bg-gray-50"
                }`}
            >
              {tab[0].toUpperCase() + tab.slice(1)}
            </button>
          ))}
          <button
            type="button"
            className="w-full text-left flex items-center gap-2 px-3 py-2.5 rounded-lg text-red-500 cursor-pointer hover:bg-red-50 transition-colors"
            onClick={() => {
              Cookies.remove("token");
              Cookies.remove("is_verified");
              window.location.href = "/signin";
            }}
          >
            <LogOut size={16} />
            Log Out
          </button>
        </nav>
      </aside>

      <main className="flex-1 p-6 md:p-12 flex justify-center">
        <div className="w-full max-w-xl">
          {activeTab === "account" && (
            <div className="bg-white border border-gray-100 rounded-2xl p-6 md:p-8">
              <h2 className="text-lg font-bold text-gray-900 flex items-center gap-2 mb-6">
                Account Details <Pencil className="w-4 h-4 text-gray-400" />
              </h2>
              <form className="space-y-4">
                <div>
                  <label className="block text-sm mb-1 text-gray-600">Full Name  <span className="text-red-500">*</span> </label>
                  <input
                    name="user_name"
                    value={account?.user_name || ""}
                    onChange={handleAccountChange}
                    className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                    required
                  />
                </div>
                {errors.user_name && (
                  <p className="text-red-500 text-xs mt-1">{errors.user_name}</p>
                )}
                <div className="mb-4">
                  <label className="block text-sm mb-1 text-gray-600">Mobile Number</label>
                  <div className="flex items-center border border-gray-200 rounded-lg px-2 bg-gray-50">
                    <span className="text-gray-500 mr-2">
                      {getCountryCode(account?.user_phone_number)}
                    </span>

                    <input
                      type="text"
                      name="user_phone_number"
                      className="flex-1 border-0 p-2 bg-gray-50 focus:outline-none"
                      value={stripCountryCode(account?.user_phone_number)}
                      disabled
                    />
                  </div>
                </div>
                <div className="mb-4">
                  <label className="block text-sm mb-1 text-gray-600">WhatsApp Number</label>
                  <div className="flex items-center border border-gray-300 rounded-lg px-2 focus-within:border-primary transition-colors">
                    <span className="text-gray-500 mr-2">
                      {account?.user_alternate_number
                        ? getCountryCode(account?.user_alternate_number)
                        : (process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971")}
                    </span>

                    <input
                      type="text"
                      inputMode="numeric"
                      name="user_alternate_number"
                      placeholder="Phone number"
                      className="flex-1 border-0 p-2 focus:outline-none"
                      value={stripCountryCode(account?.user_alternate_number)}
                      onChange={(e) => {
                        const val = e.target.value;
                        if (!val) {
                          setAccount({
                            ...account,
                            user_alternate_number: "",
                          });
                        } else {
                          const code = getCountryCode(account?.user_alternate_number || (process.env.NEXT_PUBLIC_COUNTRY_CODE || "+971"));
                          setAccount({
                            ...account,
                            user_alternate_number: code + val,
                          });
                        }
                      }}
                    />
                  </div>
                </div>
                <Button
                  type="button"
                  variant="primary"
                  loading={loading}
                  onClick={() => updateUser(account)}
                >
                  Save
                </Button>
              </form>
            </div>
          )}

          <Modal
            isOpen={confirmDelete.open}
            onClose={() => setConfirmDelete({ open: false, addressId: null })}
            panelClassName="max-w-sm text-center p-6"
          >
            <h2 className="text-lg font-semibold mb-3 text-gray-900">Delete Address</h2>
            <p className="mb-6 text-sm text-gray-600">
              Are you sure you want to delete this address?
            </p>
            <div className="flex justify-center gap-3">
              <Button
                variant="primary"
                className="!bg-red-500 hover:!bg-red-600"
                onClick={() => {
                  deleteAddress(confirmDelete.addressId);
                  setConfirmDelete({ open: false, addressId: null });
                }}
              >
                Confirm
              </Button>
              <Button
                variant="outline"
                onClick={() => setConfirmDelete({ open: false, addressId: null })}
              >
                Cancel
              </Button>
            </div>
          </Modal>

          {activeTab === "address" && (
            <div className="w-full">
              {!showForm ? (
                <div className="bg-white border border-gray-100 rounded-2xl p-6 md:p-8">
                  <div className="flex justify-between items-center mb-6">
                    <h2 className="text-lg font-bold text-gray-900">Shipping Address</h2>
                    <button
                      onClick={() => setShowForm(true)}
                      className="text-sm text-primary hover:text-secondary font-medium pl-3 cursor-pointer"
                    >
                      Add Address
                    </button>
                  </div>
                  <div className="space-y-3">
                    {addresses.length > 0 ? (
                      addresses.map((addr, idx) => (
                        <div
                          key={idx}
                          className="border border-gray-200 rounded-xl p-4 flex justify-between items-start"
                        >
                          <div>
                            <p className="font-medium text-gray-900">
                              {addr.user_address_name || "Address"}
                            </p>
                            <p className="text-sm text-gray-600">
                              {addr.address}
                            </p>
                            {addr.landmark && (
                              <p className="text-sm text-gray-600">
                                Landmark: {addr.landmark}
                              </p>
                            )}
                            <p className="text-sm text-gray-600">City: {addr.city_name}</p>
                            <p className="text-sm text-gray-600">PH: {addr.user_mobile}</p>
                            {addr.user_alternate_number && (
                              <p className="text-sm text-gray-600">
                                Alternate: {addr.user_alternate_number}
                              </p>
                            )}
                          </div>
                          <div className="flex items-center gap-1">
                            <button
                              onClick={() => handleEdit(idx)}
                              className="p-1.5 rounded-full text-gray-400 hover:text-primary hover:bg-primary/10 transition-colors cursor-pointer"
                            >
                              <Pencil className="w-4 h-4" />
                            </button>

                            <button
                              onClick={() =>
                                setConfirmDelete({ open: true, addressId: addr.user_address_id })
                              }
                              className="p-1.5 rounded-full text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors cursor-pointer"
                            >
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </div>
                        </div>
                      ))
                    ) : (
                      <div className="text-center py-8 border border-dashed border-gray-200 rounded-xl bg-gray-50">
                        <p className="text-gray-500 mb-2">No address found.</p>
                        <button
                          onClick={() => setShowForm(true)}
                          className="text-primary font-medium hover:underline cursor-pointer"
                        >
                          Add an address
                        </button>
                      </div>
                    )}
                  </div>
                </div>
              ) : (
                <div className="bg-white border border-gray-100 rounded-2xl p-6 md:p-8">
                  <h2 className="text-lg font-bold text-gray-900 mb-6">
                    {form.id ? "Edit Address" : "Add Address"}
                  </h2>
                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      submitAddress(form);
                    }}
                    className="space-y-4">
                    <div>
                      <label className="block text-sm mb-1 text-gray-600">Title</label>
                      <input
                        name="title"
                        value={form.title}
                        onChange={handleAddressChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                      />
                    </div>
                    <div>
                      <label className="block text-sm mb-1 text-gray-600">Phone Number</label>
                      <input
                        name="phone"
                        value={form.phone}
                        onChange={handleAddressChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                      />
                    </div>
                    <div>
                      <label className="block text-sm mb-1 text-gray-600">City</label>
                      <select
                        name="city"
                        value={form.city}
                        onChange={handleAddressChange}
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
                        onChange={handleAddressChange}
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
                        onChange={handleAddressChange}
                        className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
                        required
                      />
                    </div>
                    <div className="flex gap-3">
                      <Button type="submit" variant="primary">
                        Save
                      </Button>
                      <Button
                        type="button"
                        variant="outline"
                        onClick={() => {
                          setShowForm(false);
                          setEditIndex(null);
                          setForm({ title: "", phone: "", address: "", city: "", whatsapp: "" });
                        }}
                      >
                        Cancel
                      </Button>
                    </div>
                  </form>
                </div>
              )}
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
            </div>
          )}

          {activeTab === "orders" && (
            <div className="w-full">
              <h2 className="text-lg font-bold text-gray-900 mb-4">Order History</h2>
              {orders.length ? (
                <div className="space-y-3">
                  {orders.map((order) => (
                    <div
                      key={order.order_id}
                      className="bg-white border border-gray-100 rounded-2xl p-4 flex justify-between items-center cursor-pointer hover:border-gray-300 transition-colors"
                      onClick={() => {
                        router.push(`/orders/${order.order_id}`);
                      }}
                    >
                      <div>
                        <p className="text-md font-medium text-gray-900">Order ID: {order.order_string}</p>
                        <p className="text-sm text-gray-600">
                          Order Date: <strong>{order.order_date}</strong>
                        </p>
                        <p className="text-sm text-gray-600">
                          Order Time: <strong>{order.order_time}</strong>
                        </p>
                        <p className="text-sm text-gray-500">Payment Mode: {order.payment_mode}</p>
                      </div>
                      <div className="text-right">
                        <span
                          className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium mb-2 whitespace-nowrap ${getStatusToneClasses(order.order_status)}`}
                        >
                          {order.order_status === "Placed" ? "Order Placed" : (order.order_status === "Cancelled" ? "Order Placed" : order.order_status)}
                        </span>

                        <div className="flex justify-end items-center gap-1">
                          <p className="text-sm font-semibold text-gray-600">Total:</p>
                          <p className="text-base font-bold text-gray-900">AED {order.total_amount}</p>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              ) : (
                <p className="text-gray-500 text-sm">No orders found.</p>
              )}
            </div>
          )}
        </div>
        <ToastContainer position="top-right" autoClose={2000} />
      </main>
    </div>
  );
}