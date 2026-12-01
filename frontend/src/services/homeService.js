import { callAPI } from "@/utils/fetchApi";

export const fetchBanners = () => callAPI("GET_BANNERS");

export const fetchServices = () => callAPI("GET_SERVICE");

export const fetchRecommendShops = () => callAPI("GET_RECOMMENDED_SHOP_LIST");

export const searchShops = (payload) => callAPI("SEARCH_SHOPS", "POST", payload);

export const fetchShops = (payload) =>
  callAPI("GET_HOME_NEARBY_SHOPS_ON", "POST", payload);

export const fetchShopsOff = (payload) =>
  callAPI("GET_HOME_NEARBY_SHOPS_OFF", "POST", payload);

export const fetchBannerShops = (payload) =>
  callAPI("GET_BANNER_SHOP", "POST", payload);

export const fetchPartners = () => callAPI("GET_PARTNERS");