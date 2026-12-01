"use client";

import { useState, useEffect } from "react";

import CategoryList from "./CategoryList";
import ProductList from "./ProductList";
import {
  fetchCategory,
  fetchCategoryWiseProduct,
} from "@/services/productService";

const CategoryPage = ({ id }) => {
  const [selectedCategory, setSelectedCategory] = useState("");
  const [categories, setCategories] = useState([]);
  const [products, setProducts] = useState([]);

  const emptyTheState = () => {
    setProducts([]);
    setCategories([]);
    setSelectedCategory("");
  };

  const getCategory = async () => {
    try {
      const catResponse = await fetchCategory({ shop_id: id });
      if (catResponse?.status && catResponse?.data?.length) {
        const selCat = catResponse.data[0].category_id;
        setSelectedCategory(selCat);
        setCategories(catResponse.data);
      } else {
        emptyTheState();
      }
    } catch (error) {
      emptyTheState();
    }
  };

  const getProducts = async () => {
    try {
      const prodRes = await fetchCategoryWiseProduct({
        category_id: selectedCategory,
      });
      if (prodRes?.status && prodRes?.data?.length) {
        setProducts(prodRes.data);
      } else {
        setProducts([]);
      }
    } catch (error) {
      setProducts([]);
    }
  };

  const categoryHandler = (cat_id) => {
    setSelectedCategory(cat_id);
  };

  useEffect(() => {
    if (selectedCategory) {
      getProducts();
    }
  }, [selectedCategory]);

  useEffect(() => {
    getCategory();
  }, [id]);

  return (
    <div className="px-4 md:px-6 lg:px-8 xl:px-12 mt-6 sm:mt-8 md:mt-10">
      <div className="flex flex-col gap-6 md:gap-8 lg:gap-10 xl:gap-12 md:flex-row">
        <div className="w-full md:w-1/4 lg:w-1/5">
          <CategoryList
            data={categories}
            selectedCategory={selectedCategory}
            handleChange={categoryHandler}
          />
        </div>
        <ProductList data={products} />
      </div>
    </div>
  );
};

export default CategoryPage;
