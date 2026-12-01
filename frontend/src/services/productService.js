import { callAPI } from "@/utils/fetchApi";

export const fetchServiceShopOn = (payload) =>
  callAPI("GET_SERVICE_SHOP_ON", "POST", payload);


export const fetchServiceShopOff = (payload) =>
  callAPI("GET_SERVICE_SHOP_OFF", "POST", payload);

export const fetchCategory = (payload) =>
  callAPI("GET_CATEGORY", "POST", payload);

export const fetchCategoryWiseProduct = (payload) =>
  callAPI("GET_CATEGORY_PRODUCTS", "POST", payload);

export const fetchSearchProduct = (payload) =>
  callAPI("SEARCH_PRODUCTS", "POST", payload);