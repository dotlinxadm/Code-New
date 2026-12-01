"use client";
import { useState, useRef } from "react";
import {
  GoogleMap,
  Marker,
  useLoadScript,
  Autocomplete,
} from "@react-google-maps/api";
import Modal from "@/components/ui/Modal";
import Button from "@/components/ui/Button";

const centerFromEnv = {
  lat: 28.6139, // fallback Delhi coords
  lng: 77.2090,
};

export default function MapModal({ onClose, onSelect }) {
  const { isLoaded } = useLoadScript({
    googleMapsApiKey: process.env.NEXT_PUBLIC_GOOGLE_API_KEY,
    libraries: ["places"],
  });

  const mapRef = useRef(null);
  const autoRef = useRef(null);

  const [center, setCenter] = useState(centerFromEnv);
  const [markerPos, setMarkerPos] = useState(centerFromEnv);
  const [selectedAddress, setSelectedAddress] = useState("");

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

  const handleUseCurrentLocation = () => {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          const newLoc = {
            lat: position.coords.latitude,
            lng: position.coords.longitude,
          };
          setCenter(newLoc);
          setMarkerPos(newLoc);
          
          // Reverse geocode immediately
          const geocoder = new window.google.maps.Geocoder();
          geocoder.geocode({ location: newLoc }, (results, status) => {
            if (status === "OK" && results[0]) {
              setSelectedAddress(results[0].formatted_address);
            }
          });
        },
        (error) => {
          console.error("Error getting location: ", error);
          alert("Could not get your current location.");
        }
      );
    } else {
      alert("Geolocation is not supported by your browser.");
    }
  };

  const handleUseAddress = async () => {
    try {
      const res = await fetch(
        `https://maps.googleapis.com/maps/api/geocode/json?latlng=${markerPos.lat},${markerPos.lng}&key=${process.env.NEXT_PUBLIC_GOOGLE_API_KEY}`
      );
      const data = await res.json();
      const address =
        data.results?.[0]?.formatted_address || selectedAddress || "";

      onSelect({
        address,
        latitude: markerPos.lat,
        longitude: markerPos.lng,
      });
    } catch (err) {
      console.error("Failed to fetch address", err);
    } finally {
      onClose();
    }
  };

  if (!isLoaded) {
    return (
      <Modal isOpen zIndex="z-[60]" panelClassName="max-w-xs p-6 text-center">
        <span className="w-8 h-8 border-2 border-gray-200 border-t-primary rounded-full animate-spin mx-auto block mb-3" />
        <p className="text-gray-600">Loading map...</p>
      </Modal>
    );
  }

  return (
    <Modal isOpen onClose={onClose} zIndex="z-[60]" panelClassName="max-w-3xl p-4">
      <h2 className="text-lg font-semibold mb-3 text-gray-900">Select Address</h2>

      {/* Autocomplete Search and Live Address */}
      <div className="flex gap-2 mb-3">
        <div className="flex-1">
          <Autocomplete
            onLoad={(ref) => (autoRef.current = ref)}
            onPlaceChanged={handlePlaceChanged}
          >
            <input
              type="text"
              placeholder="Search for address"
              className="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-primary transition-colors"
            />
          </Autocomplete>
        </div>
        <button
          onClick={handleUseCurrentLocation}
          className="px-3 py-2 bg-primary/10 text-primary rounded-lg border border-primary/20 hover:bg-primary/20 flex items-center justify-center whitespace-nowrap cursor-pointer transition-colors"
          title="Use current location"
        >
          Live Address
        </button>
      </div>

      {/* Google Map */}
      <div className="relative h-[400px] w-full mb-4 rounded-xl overflow-hidden">
        <GoogleMap
          mapContainerStyle={{ width: "100%", height: "100%" }}
          center={center}
          zoom={15}
          onLoad={(map) => (mapRef.current = map)}
          onClick={handleMapClick}
          options={{ disableDefaultUI: false }}
        >
          <Marker
            position={markerPos}
            draggable={true}
            onDragEnd={(e) => {
              const pos = {
                lat: e.latLng.lat(),
                lng: e.latLng.lng(),
              };
              setMarkerPos(pos);
              setCenter(pos);
            }}
          />
        </GoogleMap>
      </div>

      {/* Buttons */}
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
}
