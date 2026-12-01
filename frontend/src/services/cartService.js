import { callAPI } from "@/utils/fetchApi";

export const fetchAddCartItems = (payload) =>
  callAPI("ADD_CART_ITEM", "POST", payload);

export const fetcRemoveCartItems = (payload) =>
  callAPI("REMOVE_CART_ITEM", "POST", payload);

export const fetchClearCart = (payload) =>
  callAPI("CLEAR_CART", "POST", payload);

export const fetchGetCart = () => callAPI("GET_CART");

export const createOrder = (payload) =>
  callAPI("CREATE_ORDER", "POST", payload);

export const createPayment = (payload) =>
  callAPI("CREATE_PAYMENT", "POST", payload);

export const paymentReturn = (params) =>
  callAPI("PAYMENT_RETURN", "GET", null, false, params);

export const createStripePayment = (payload) =>
  callAPI("CREATE_STRIPE_PAYMENT", "POST", payload);

export const stripePaymentReturn = (params) =>
  callAPI("STRIPE_PAYMENT_RETURN", "GET", null, false, params);
