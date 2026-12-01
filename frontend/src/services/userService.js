import { callAPI } from "@/utils/fetchApi";

export const fetchUser = (data) => callAPI("LOGIN", "POST", data);

export const verifyUser = (data) => callAPI("VERIFY", "POST", data);

export const fetchUserInfo = () => callAPI("GET_USER_INFO", "GET");

export const updateUserInfo = (data) => callAPI("UPDATE_USER_INFO", "POST", data);

export const addAddress = (data) => callAPI("ADD_USER_ADDRESS", "POST", data)

export const fetchAddress = () => callAPI("GET_USER_ADDRESS", "GET");

export const deleteUserAddress = (data) => callAPI("DELETE_USER_ADDRESS", "POST", data)

export const fetchOrders = () => callAPI("GET_USER_ORDER", "GET")

export const fetchSingleOrders = (data) => callAPI("GET_SINGLE_ORDER", "POST", data)

export const cancelOrder = (data) => callAPI("CANCEL_ORDER", "POST", data)