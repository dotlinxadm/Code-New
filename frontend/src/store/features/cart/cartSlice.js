"use client";

import { createSlice, createAsyncThunk } from "@reduxjs/toolkit";
import {
  fetchAddCartItems,
  fetcRemoveCartItems,
  fetchGetCart,
  fetchClearCart,
} from "@/services/cartService";

// Async Thunks
export const fetchCart = createAsyncThunk("cart/fetchCart", async () => {
  return await fetchGetCart();
});

export const addToCart = createAsyncThunk("cart/addToCart", async (payload) => {
  return await fetchAddCartItems(payload);
});

export const removeFromCart = createAsyncThunk(
  "cart/removeFromCart",
  async (payload) => {
    return await fetcRemoveCartItems(payload);
  }
);

export const clearCart = createAsyncThunk("cart/clearCart", async (payload) => {
  return await fetchClearCart(payload);
});

const cartSlice = createSlice({
  name: "cart",
  initialState: {
    items: [],
    deliveryCharge: 0,
  },
  reducers: {},
  extraReducers: (builder) => {
    builder
      .addCase(fetchCart.fulfilled, (state, action) => {
        state.items = action.payload?.data || [];
        state.deliveryCharge = action.payload.response?.delivery_charge || 0;
      })
      .addCase(clearCart.fulfilled, (state) => {
        state.items = [];
        state.deliveryCharge = 0;
      });
  },
});

export default cartSlice.reducer;
