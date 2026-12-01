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

const checkMobileNumber = async (mobile) => {
	const mobileNumber = "+91" + mobile;

	if (mobile != "") {
		const fetchedData = await fetchData(mobileNumber)

		const userName = document.getElementById('shop_name')
		const selectPickupAddress = document.getElementById('pickup_address')
		const selectDropAddress = document.getElementById('drop_address')
		if (fetchedData && fetchedData.userAddress) {

			selectPickupAddress.innerHTML = ''
			selectDropAddress.innerHTML = ''
			userName.value=''

			userName.value = fetchedData.shop_name
			appendData(selectPickupAddress, fetchedData.userAddress)
			appendData(selectDropAddress, fetchedData.userAddress)
		} else {
			selectPickupAddress.innerHTML = ''
			selectDropAddress.innerHTML = ''
			userName.value=''
		}
	}
}

// const checkMobileNumber = async (mobile) => {
// 	const mobileNumber = "+91" + mobile;

// 	if(localStorage.mobileNumber != mobileNumber){
// 		localStorage.mobileNumber = mobileNumber
// 		if (mobile != "") {
// 			const fetchedData = await fetchData(mobileNumber)
	
// 			const selectPickupAddress = document.getElementById('pickup_address')
// 			const selectDropAddress = document.getElementById('drop_address')
// 			// const batch_drop_address = document.getElementById('batch_drop_address')
// 			if (fetchedData && fetchedData.userAddress) {
	
// 				selectPickupAddress.innerHTML = ''
// 				selectDropAddress.innerHTML = ''
// 				// batch_drop_address.innerHTML = ''
	
// 				appendData(selectPickupAddress, fetchedData.userAddress)
// 				appendData(selectDropAddress, fetchedData.userAddress)
// 				// appendData(batch_drop_address, fetchedData.userAddress)
// 			} else {
// 				selectPickupAddress.innerHTML = ''
// 				selectDropAddress.innerHTML = ''
// 				// batch_drop_address.innerHTML = ''
// 			}
// 		}
// 	}

// }

function appendData(parent, response) {
	parent.innerHTML += `<option selected disabled>Choose Address</option>`

	for (let i = 0; i < response.length; i++) {
		const test = `<option value="${response[i].user_address_id}">${response[i].user_address_details}</option>`

		parent.innerHTML += test
	}
}

var i = 0;
$('#add').click(async function () {
	i++;
	$('#duplicate').append(
		`
		<div class="form-group mt-4" id="duplicate${i}">
			<div class="row mt-2" style="width: 100%">
				<div class="col-sm-4">
					<input type="text" class="form-control" name="batch_drop_address[]" id="batch_drop_address" placeholder="Enter drop address">
				</div>
				<div class="col-sm-4">
					<input type="text" class="form-control" name="batch_drop_latitude[]" id="batch_drop_latitude" placeholder="Enter latitude">
				</div>
				<div class="col-sm-4">
					<input type="text" class="form-control" name="batch_drop_longitude[]" id="batch_drop_longitude" placeholder="Enter longitude">
				</div>
			</div>
			<div class="row mt-2">
				<div class="col-sm-6">
					<input type="number" class="form-control" name="batch_drop_mobile_number[]" id="batch_drop_mobile_number" placeholder="Enter drop mobile number">
				</div>
				<div class="col-sm-5">
					<input type="text" class="form-control" name="batch_items[]" id="batch_items" placeholder="Add task details">
				</div>
				<div class="col-sm-1" style="padding-left: 0px !important">
					<button type="button" name="remove" class="btn btn-danger btn_remove" id="${i}">X</button>
				</div>
			</div>
		</div>
		`
	);
});
$(document).on('click', '.btn_remove', function () {
	var button_id = $(this).attr("id");
	$('#duplicate' + button_id + '').remove();
});