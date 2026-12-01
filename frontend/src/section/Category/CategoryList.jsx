"use client";

import { useState } from "react";
import { ChevronRight, SlidersHorizontal, X } from "lucide-react";
import Modal from "@/components/ui/Modal";

const CategoryRow = ({ cat, isActive, onSelect }) => (
  <div
    className={`flex items-center justify-between px-3 py-2.5 rounded-lg cursor-pointer transition-colors ${
      isActive ? "bg-primary/10" : "hover:bg-gray-50"
    }`}
    onClick={onSelect}
  >
    <div
      className={`font-medium text-sm ${
        isActive ? "text-primary font-semibold" : "text-gray-700"
      }`}
    >
      {cat.category_name}
    </div>
    <ChevronRight
      size={16}
      className={isActive ? "text-primary" : "text-gray-300"}
    />
  </div>
);

const CategoryList = ({ data, selectedCategory, handleChange }) => {
  const [isSheetOpen, setIsSheetOpen] = useState(false);

  const selectedCategoryName = data?.find(
    (cat) => cat.category_id === selectedCategory
  )?.category_name;

  const onSelect = (cat_id) => {
    handleChange(cat_id);
    setIsSheetOpen(false);
  };

  return (
    <>
      {/* Mobile: trigger button that opens a bottom sheet */}
      <button
        type="button"
        onClick={() => setIsSheetOpen(true)}
        className="md:hidden flex items-center justify-between gap-2 w-full bg-white border border-gray-100 rounded-xl px-4 py-3"
      >
        <span className="flex items-center gap-2 text-sm font-medium text-gray-700">
          <SlidersHorizontal size={16} className="text-primary" />
          {selectedCategoryName || "Filter"}
        </span>
        <ChevronRight size={16} className="text-gray-400" />
      </button>

      <Modal
        isOpen={isSheetOpen}
        onClose={() => setIsSheetOpen(false)}
        align="bottom"
      >
        <div className="px-5 py-5">
          <div className="flex items-center justify-between mb-4">
            <div className="text-lg font-bold text-gray-900">Categories</div>
            <button
              type="button"
              onClick={() => setIsSheetOpen(false)}
              aria-label="Close"
              className="p-1.5 rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors cursor-pointer"
            >
              <X size={20} />
            </button>
          </div>
          <div className="flex flex-col gap-1">
            {data?.length
              ? data.map((cat) => (
                  <CategoryRow
                    key={cat.category_id}
                    cat={cat}
                    isActive={cat.category_id === selectedCategory}
                    onSelect={() => onSelect(cat.category_id)}
                  />
                ))
              : null}
          </div>
        </div>
      </Modal>

      {/* Desktop: always-visible sidebar list */}
      <div className="hidden md:block bg-white border border-gray-100 rounded-2xl px-5 py-5 w-full h-fit md:sticky md:top-20">
        <div className="flex items-center gap-2">
          <div className="bg-primary w-5 h-2 rounded-xl mt-1"></div>
          <div className="bg-primary w-2 h-2 rounded-4xl mt-1"></div>
          <div className="text-xl font-bold text-gray-900 ms-3">Categories</div>
        </div>
        <div className="mt-6 flex flex-col gap-1">
          {data?.length
            ? data.map((cat) => (
                <CategoryRow
                  key={cat.category_id}
                  cat={cat}
                  isActive={cat.category_id === selectedCategory}
                  onSelect={() => handleChange(cat.category_id)}
                />
              ))
            : null}
        </div>
      </div>
    </>
  );
};

export default CategoryList;
