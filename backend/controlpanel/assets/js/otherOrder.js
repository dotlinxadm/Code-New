window.addEventListener(
    'load', () => {
        localStorage.removeItem('pickupAddress')
        localStorage.removeItem('deliveryAddress')
        localStorage.removeItem('cart')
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

const userMobileNumber = document.getElementById('user_mobile_number');
const selectPickupAddress = document.getElementById('pickup_address');
const selectDeliveryAddress = document.getElementById('delivery_address');
const userId = document.getElementById('userId');
const city = document.getElementById('city');
const productName = document.getElementById('product');
const quantity = document.getElementById('quantity');
const productPrice = document.getElementById('price');
const renderCartProducts = document.getElementById('renderCartProducts');
const product_total = document.getElementById('product_total');
const delivery_charge = document.getElementById('delivery_charge');
const packing_charge = document.getElementById('packing_charge');
const peak_charge = document.getElementById('peak_charge');
const surge_charge = document.getElementById('surge_charge');
const payment_mode = document.getElementById('payment_mode');
const total_amount = document.getElementById('total_amount');
const createBtn = document.getElementById('createBtn');

const checkMobileNumber = async (mobile) => {
    const mobileNumber = "+91" + mobile;

    if (mobile != "") {
        const fetchedData = await fetchData(mobileNumber)

        if (fetchedData && fetchedData.userAddress) {

            selectPickupAddress.innerHTML = ''
            selectDeliveryAddress.innerHTML = ''
            userId.value = fetchedData.user_id

            appendAddressData(selectPickupAddress, fetchedData.userAddress)
            appendAddressData(selectDeliveryAddress, fetchedData.userAddress)
        } else {
            selectPickupAddress.innerHTML = ''
            selectDeliveryAddress.innerHTML = ''
            userId.value = ''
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

const setPickupAddress = async (addressId) => {
    const getAddressDetails = await getAddressDetailsById(addressId);
    localStorage.setItem('pickupAddress', JSON.stringify(getAddressDetails.userAddress));
}

const setDeliveryAddress = async (addressId) => {
    const getAddressDetails = await getAddressDetailsById(addressId);
    localStorage.setItem('deliveryAddress', JSON.stringify(getAddressDetails.userAddress));
}

const addCart = async () => {
    if (productName.value == "") {
        productName.style.border = '1px solid red'
        shake(productName)
        return false
    } else {
        productName.style.border = '1px solid #bfc9d4'
        if (quantity.value == 0) {
            quantity.style.border = '1px solid red'
            shake(quantity)
            return false
        } else {
            quantity.style.border = '1px solid #bfc9d4'
            if (productPrice.value == 0) {
                productPrice.style.border = '1px solid red'
                shake(productPrice)
                return false
            } else {
                productPrice.style.border = '1px solid #bfc9d4'

                const existingCart = localStorage.cart ? JSON.parse(localStorage.cart) : []

                const proData = {
                    product_name: productName.value,
                    quantity: parseInt(quantity.value),
                    product_price: productPrice.value
                }

                existingCart.push(proData)

                localStorage.cart = JSON.stringify(existingCart)

                await initCart()

                $('#productModal').modal('hide');
                productName.value = '';
                quantity.value = 0;
                productPrice.value = 0;
            }
        }
    }
}

const renderCart = (product, index) => {
    return `<tr>
                <td class="text-center">${product.product_name} <span class="ml-2" style="cursor:pointer" onclick="removeCartItem(${index})">❌</span></td>
                <td class="text-center">${product.quantity}</td>
                <td class="text-center">${product.product_price}</td>
            </tr>`
}

const removeCartItem = async (index) => {
    const existingCart = JSON.parse(localStorage.getItem('cart'))

    const newCart = existingCart.filter((item, i) => i != index)

    localStorage.cart = JSON.stringify(newCart)

    await initCart()
}

const initCart = async () => {
    let localStorageCart = JSON.parse(localStorage.cart)

    if (localStorageCart.length) {
        renderCartProducts.innerHTML = ''
        let i = 0;
        for (const product of localStorageCart) {
            renderCartProducts.innerHTML += renderCart(product, i)
            i++;
        }
    } else {
        userId.value = ''
        productName.value = ''
        quantity.value = 0
        productPrice.value = 0
        renderCartProducts.innerHTML = `<tr><td class="text-center" colspan="3">Cart is empty</td></tr>`
    }

    calculateTotalAmount()
}

const calculateTotalAmount = () => {
    const existingCart = localStorage.cart ? JSON.parse(localStorage.cart) : []

    let productTotal = 0
    if (existingCart.length) {
        for (const product of existingCart) {
            productTotal += parseInt(product.quantity * product.product_price)
        }
    }

    product_total.value = parseInt(productTotal)

    total_amount.value = parseInt(productTotal) + parseInt(delivery_charge.value) + parseInt(packing_charge.value) + parseInt(peak_charge.value) + parseInt(surge_charge.value)
}

const createOrder = () => {
    const pickupAddress = localStorage.pickupAddress ? JSON.parse(localStorage.pickupAddress) : null;
    const deliveryAddress = localStorage.deliveryAddress ? JSON.parse(localStorage.deliveryAddress) : null;
    const products = localStorage.cart ? JSON.parse(localStorage.cart) : [];

    if (products.length) {
        if (pickupAddress && deliveryAddress) {
            if (city.value == "") {
                city.style.border = '1px solid red'
                shake(city)
                return false
            } else {
                city.style.border = '1px solid #bfc9d4'
                if (payment_mode.value == "") {
                    payment_mode.style.border = '1px solid red'
                    shake(payment_mode)
                    return false
                } else {
                    payment_mode.style.border = '1px solid #bfc9d4'

                    createBtn.disabled = true

                    $.ajax({
                        type: "POST",
                        url: "ajax/createOrder/createOtherOrder.php",
                        data: {
                            pickupAddress,
                            deliveryAddress,
                            products,
                            city_id: city.value,
                            delivery_charge: delivery_charge.value,
                            packing_charge: packing_charge.value,
                            peak_charge: peak_charge.value,
                            surge_charge: surge_charge.value,
                            product_total: product_total.value,
                            total_amount: total_amount.value,
                            payment_method: payment_mode.value
                        },
                        success: function (data) {
                            if (data.status) {
                                notify(`Order created successfully. Order ID : ${data.order_string}`, 1)

                                localStorage.removeItem('pickupAddress')
                                localStorage.removeItem('deliveryAddress')
                                localStorage.removeItem('cart')

                                userMobileNumber.value = ''
                                selectPickupAddress.innerHTML = ''
                                selectDeliveryAddress.innerHTML = ''
                                userId.value = ''
                                city.value = ''
                                productName.value = ''
                                quantity.value = 0
                                productPrice.value = 0
                                renderCartProducts.innerHTML = `<tr><td class="text-center" colspan="3">Cart is empty</td></tr>`
                                delivery_charge.value = 0
                                packing_charge.value = 0
                                peak_charge.value = 0
                                surge_charge.value = 0
                                total_amount.value = 0
                                payment_mode.value = ''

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
            }
        } else {
            notify('Address is required', 0)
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