window.addEventListener(
    'load', () => {
        localStorage.removeItem('deliveryAddress')
        localStorage.removeItem('shop')
        localStorage.removeItem('product')
        localStorage.removeItem('cart')
        localStorage.removeItem('charges')
    }
)

const fetchData = async (mobile) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/getUserAddress.php",
        data: {
            phone: mobile
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const getAddressDetailsById = async (addressId) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/createOrder/getAddressDetailsById.php",
        data: {
            addressId
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const fetchShops = async (latitude, longitude) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/createOrder/getNearbyShops.php",
        data: {
            latitude,
            longitude
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const getShopDetailsById = async (shopId) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/createOrder/getShopDetailsById.php",
        data: {
            shopId
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const fetchShopProducts = async (shopId) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/createOrder/getShopProducts.php",
        data: {
            shopId
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const fetchProdDetails = async (productId) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/createOrder/getProductById.php",
        data: {
            productId
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const getCharges = async (shop_id, latitude, longitude, products) => {
    return await $.ajax({
        method: "POST",
        url: "ajax/createOrder/getCharges.php",
        data: {
            shop_id,
            latitude,
            longitude,
            products
        },
        success: function (result) { },
        error: function (error) {
            console.log(error)
        },
    });
}

const userMobileNumber = document.getElementById('user_mobile_number');
const selectDeliveryAddress = document.getElementById('delivery_address');
const userId = document.getElementById('userId');
const selectShop = document.getElementById('shop');
const selectProduct = document.getElementById('product');
const selectUnit = document.getElementById('unit');
const quantity = document.getElementById('quantity');
const renderCartProducts = document.getElementById('renderCartProducts');
const product_total = document.getElementById('product_total');
const delivery_charge = document.getElementById('delivery_charge');
const packing_charge = document.getElementById('packing_charge');
const tax = document.getElementById('tax');
const peak_charge = document.getElementById('peak_charge');
const peak_commend = document.getElementById('peak_commend');
const surge_charge = document.getElementById('surge_charge');
const surge_commend = document.getElementById('surge_commend');
const payment_mode = document.getElementById('payment_mode');
const total_amount = document.getElementById('total_amount');
const createBtn = document.getElementById('createBtn');

const DeliCharge = document.getElementById('DeliCharge');
const PackCharge = document.getElementById('PackCharge');
const TaxCharge = document.getElementById('TaxCharge');
const PeakCharge = document.getElementById('PeakCharge');
const SurgeCharge = document.getElementById('SurgeCharge');
const paymentMode = document.getElementById('paymentMode');
const totalAmt = document.getElementById('totalAmt');

const checkMobileNumber = async (mobile) => {
    const mobileNumber = "+91" + mobile;

    if (mobile != "") {
        const fetchedData = await fetchData(mobileNumber)

        if (fetchedData && fetchedData.userAddress) {

            selectDeliveryAddress.innerHTML = ''
            userId.value = fetchedData.user_id
            selectShop.innerHTML = ''
            selectProduct.innerHTML = ''
            selectUnit.innerHTML = ''
            quantity.value = 0

            appendAddressData(selectDeliveryAddress, fetchedData.userAddress)
        } else {
            selectDeliveryAddress.innerHTML = ''
            userId.value = ''
            selectShop.innerHTML = ''
            selectProduct.innerHTML = ''
            selectUnit.innerHTML = ''
            quantity.value = 0
        }
    }
}

const appendAddressData = (parent, response) => {
    parent.innerHTML += `<option selected disabled>Choose Address</option>`

    for (let i = 0; i < response.length; i++) {
        const optionHTML = `<option value="${response[i].user_address_id}">${response[i].user_address_details}</option>`

        parent.innerHTML += optionHTML
    }
}

const getNearbyShops = async (addressId) => {
    const getAddressDetails = await getAddressDetailsById(addressId);
    if (getAddressDetails && getAddressDetails.userAddress) {
        selectShop.innerHTML = ''
        selectProduct.innerHTML = ''
        selectUnit.innerHTML = ''
        quantity.value = 0

        localStorage.setItem('deliveryAddress', JSON.stringify(getAddressDetails.userAddress));
        const getShops = await fetchShops(getAddressDetails.userAddress.user_address_latitude, getAddressDetails.userAddress.user_address_longitude);
        appendShopData(selectShop, getShops.shopsData);
    } else {
        selectShop.innerHTML = ''
        selectProduct.innerHTML = ''
        selectUnit.innerHTML = ''
        quantity.value = 0
    }
}

const appendShopData = (parent, response) => {
    parent.innerHTML += `<option selected disabled>Select Shop</option>`

    for (let i = 0; i < response.length; i++) {
        const optionHTML = `<option value="${response[i].shop_id}">${response[i].shop_name}</option>`

        parent.innerHTML += optionHTML
    }
}

const getShopProducts = async (shopId) => {
    const getShopDetails = await getShopDetailsById(shopId);
    if (getShopDetails && getShopDetails.shopData) {
        selectProduct.innerHTML = ''
        selectUnit.innerHTML = ''
        quantity.value = 0

        localStorage.setItem('shop', JSON.stringify(getShopDetails.shopData));
        localStorage.setItem('cart', JSON.stringify([]));
        const getProducts = await fetchShopProducts(getShopDetails.shopData.shop_id);
        appendProductData(selectProduct, getProducts.productsData);
    } else {
        selectProduct.innerHTML = ''
        selectUnit.innerHTML = ''
        quantity.value = 0
    }
}

const appendProductData = (parent, response) => {
    parent.innerHTML += `<option selected value disabled>Select Product</option>`

    for (let i = 0; i < response.length; i++) {
        const optionHTML = `<option value="${response[i].product_id}">${response[i].product_name}</option>`

        parent.innerHTML += optionHTML
    }
}

const getProdDetails = async (productId) => {
    const getProductDetails = await fetchProdDetails(productId);

    if (getProductDetails && getProductDetails.prodData) {
        selectUnit.innerHTML = ''
        quantity.value = 0

        localStorage.setItem('product', JSON.stringify(getProductDetails.prodData))
        appendUnitData(selectUnit, getProductDetails.prodData.product_price);
    } else {
        selectUnit.innerHTML = ''
        quantity.value = 0
    }
}

const appendUnitData = (parent, response) => {
    parent.innerHTML += `<option selected value disabled>Select Variation</option>`

    for (let i = 0; i < response.length; i++) {
        const optionHTML = `<option value="${response[i].product_variation_id}">${response[i].product_variation_name + ' ' + response[i].product_variation_unit_name}</option>`

        parent.innerHTML += optionHTML
    }
}

const addCart = async () => {
    if (selectProduct.value == "") {
        selectProduct.style.border = '1px solid red'
        shake(selectProduct)
        return false
    } else {
        selectProduct.style.border = '1px solid #bfc9d4'
        if (selectUnit.value == "") {
            selectUnit.style.border = '1px solid red'
            shake(selectUnit)
            return false
        } else {
            selectUnit.style.border = '1px solid #bfc9d4'
            if (quantity.value == 0) {
                quantity.style.border = '1px solid red'
                shake(quantity)
                return false
            } else {
                quantity.style.border = '1px solid #bfc9d4'

                const existingCart = JSON.parse(localStorage.getItem('cart'))
                const localStorageProduct = JSON.parse(localStorage.getItem('product'))

                let newProduct = 1
                const existingCartProduct = existingCart.find(item => item.product_price.product_variation_id == selectUnit.value)
                if (existingCartProduct) {
                    newProduct = 0

                    for (let i = 0; i < existingCart.length; i++) {
                        const currentProduct = existingCart[i]

                        if (currentProduct.product_price.product_variation_id == selectUnit.value) {
                            existingCart[i].quantity += parseInt(quantity.value)
                        }
                    }
                }

                if (newProduct) {
                    const prodVariation = localStorageProduct.product_price.find(item => item.product_variation_id == selectUnit.value)

                    const proData = {
                        product_id: localStorageProduct.product_id,
                        product_name: localStorageProduct.product_name,
                        service: localStorageProduct.service,
                        category: localStorageProduct.category,
                        shop_id: localStorageProduct.shop_id,
                        product_price: prodVariation,
                        quantity: parseInt(quantity.value)
                    }

                    existingCart.push(proData)
                }

                localStorage.cart = JSON.stringify(existingCart)

                await initCart()

                $('#productModal').modal('hide');
                selectProduct.value = '';
                selectUnit.innerHTML = '';
                quantity.value = 0;
                localStorage.setItem('product', '')
            }
        }
    }
}

const renderCart = (product) => {
    return `<tr>
                <td class="text-center">${product.product_name} <span class="ml-2" style="cursor:pointer" onclick="removeCartItem(${product.product_price.product_variation_id})">❌</span></td>
                <td class="text-center">${product.product_price.product_variation_name + ' ' + product.product_price.product_variation_unit_name}</td>
                <td class="text-center">${product.quantity}</td>
            </tr>`
}

const removeCartItem = async (productVariationId) => {
    const existingCart = JSON.parse(localStorage.getItem('cart'))

    const newCart = existingCart.filter(item => item.product_price.product_variation_id != productVariationId)

    localStorage.cart = JSON.stringify(newCart)

    await initCart()
}

const initCart = async () => {
    let localStorageShop = JSON.parse(localStorage.shop)
    let localStorageDeliveryAddress = JSON.parse(localStorage.deliveryAddress)
    let localStorageCart = JSON.parse(localStorage.cart)

    if (localStorageCart.length) {
        renderCartProducts.innerHTML = ''
        for (const product of localStorageCart) {
            renderCartProducts.innerHTML += renderCart(product)
        }

        const getChargeDetails = await getCharges(localStorageShop.shop_id, localStorageDeliveryAddress.user_address_latitude, localStorageDeliveryAddress.user_address_longitude, localStorageCart);
        localStorage.charges = JSON.stringify(getChargeDetails)

        if (getChargeDetails.delivery_charge) {
            DeliCharge.style.display = 'block'
        }
        if (getChargeDetails.packing_charge) {
            PackCharge.style.display = 'block'
        }
        if (getChargeDetails.peak_charge) {
            PeakCharge.style.display = 'block'
        }
        if (getChargeDetails.surge_charge) {
            SurgeCharge.style.display = 'block'
        }
        if (getChargeDetails.tax) {
            TaxCharge.style.display = 'block'
        }

        paymentMode.style.display = 'block'
        totalAmt.style.display = 'block'

        delivery_charge.value = getChargeDetails.delivery_charge
        tax.value = getChargeDetails.tax
        packing_charge.value = getChargeDetails.packing_charge
        peak_charge.value = getChargeDetails.peak_charge
        peak_commend.value = getChargeDetails.peak_commend
        surge_charge.value = getChargeDetails.surge_charge
        surge_commend.value = getChargeDetails.surge_commend
    } else {
        localStorage.removeItem('charges')

        userId.value = ''
        selectUnit.innerHTML = ''
        quantity.value = 0
        renderCartProducts.innerHTML = `<tr><td class="text-center" colspan="3">Cart is empty</td></tr>`
        delivery_charge.value = 0
        packing_charge.value = 0
        tax.value = 0
        peak_charge.value = 0
        peak_commend.value = ''
        surge_charge.value = 0
        surge_commend.value = ''
        payment_mode.value = ''

        DeliCharge.style.display = 'none'
        PackCharge.style.display = 'none'
        TaxCharge.style.display = 'none'
        PeakCharge.style.display = 'none'
        SurgeCharge.style.display = 'none'
        paymentMode.style.display = 'none'
        totalAmt.style.display = 'none'
    }

    calculateTotalAmount()
}

const calculateTotalAmount = () => {
    const cartProducts = localStorage.cart ? JSON.parse(localStorage.cart) : []

    let productTotal = 0
    let taxAmount = 0

    if (cartProducts.length) {
        for (const product of cartProducts) {
            productTotal += parseInt(product.quantity * product.product_price.product_price)
        }
    }

    if (productTotal) {
        product_total.value = parseInt(productTotal)
        taxAmount = parseInt(Math.round((productTotal * tax.value) / 100))
    }

    total_amount.value = parseInt(productTotal) + parseInt(taxAmount) + parseInt(delivery_charge.value) + parseInt(packing_charge.value) + parseInt(peak_charge.value) + parseInt(surge_charge.value)
}

const createOrder = () => {
    const products = localStorage.cart ? JSON.parse(localStorage.cart) : [];
    const shop = localStorage.shop ? JSON.parse(localStorage.shop) : null;
    const charges = localStorage.charges ? JSON.parse(localStorage.charges) : null;
    const deliveryAddress = localStorage.deliveryAddress ? JSON.parse(localStorage.deliveryAddress) : null;
    const payment_method = payment_mode.value

    if (products.length && shop && charges && deliveryAddress) {
        if (payment_mode.value == "") {
            payment_mode.style.border = '1px solid red'
            shake(payment_mode)
            return false
        } else {
            payment_mode.style.border = '1px solid #bfc9d4'

            createBtn.disabled = true

            $.ajax({
                type: "POST",
                url: "ajax/createOrder/createNormalOrder.php",
                data: {
                    products,
                    shop,
                    charges,
                    deliveryAddress,
                    product_total: product_total.value,
                    total_amount: total_amount.value,
                    payment_method
                },
                success: function (data) {
                    if (data.status) {
                        notify(`Order created successfully. Order ID : ${data.order_string}`, 1)

                        localStorage.removeItem('deliveryAddress')
                        localStorage.removeItem('shop')
                        localStorage.removeItem('product')
                        localStorage.removeItem('cart')
                        localStorage.removeItem('charges')

                        userMobileNumber.value = ''
                        selectDeliveryAddress.innerHTML = ''
                        userId.value = ''
                        selectShop.innerHTML = ''
                        selectProduct.innerHTML = ''
                        selectUnit.innerHTML = ''
                        quantity.value = ''
                        renderCartProducts.innerHTML = `<tr><td class="text-center" colspan="3">Cart is empty</td></tr>`
                        delivery_charge.value = 0
                        packing_charge.value = ''
                        tax.value = ''
                        peak_charge.value = ''
                        peak_commend.value = ''
                        surge_charge.value = ''
                        surge_commend.value = ''
                        payment_mode.value = ''

                        DeliCharge.style.display = 'none'
                        PackCharge.style.display = 'none'
                        TaxCharge.style.display = 'none'
                        PeakCharge.style.display = 'none'
                        SurgeCharge.style.display = 'none'
                        paymentMode.style.display = 'none'
                        totalAmt.style.display = 'none'

                        setTimeout(() => {
                            createBtn.disabled = false
                        }, 5000);
                    } else {
                        notify(data.message, 0)
                        createBtn.disabled = false
                    }
                },
                error: function (error) {
                    console.log(error);
                    notify(error.message, 0)
                    createBtn.disabled = false
                }
            })
        }
    } else {
        notify('Cart is empty', 0)
    }
}

const notify = (msg, nature) => {
    Snackbar.show({
        text: msg,
        pos: 'bottom-right',
        actionText: nature ? 'Success' : 'Error',
        actionTextColor: nature ? '#A1D433' : '#ff2727',
        duration: 5000
    })
}