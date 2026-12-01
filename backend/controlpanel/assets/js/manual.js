window.addEventListener('load', (event) => {
	const queryString = new URLSearchParams(window.location.search)
	let msg = queryString.get('msg')
	let err = queryString.get('err')
	if (msg != null) {
		Snackbar.show({
			text: msg,
			pos: 'bottom-right',
			actionText: 'Success',
			actionTextColor: '#8dbf42',
			duration: 5000
		})
	}
	if (err != null) {
		Snackbar.show({
			text: err,
			pos: 'bottom-right',
			actionText: 'Error',
			actionTextColor: '#000000',
			backgroundColor: '#FF0000',
			duration: 5000
		})
	}
	let current_token = localStorage.getItem('current_token')
	let refresh_token = localStorage.getItem('refresh_token')
	if(current_token){
		setTimeout(() => {
			$.ajax({
				type: "POST",
				url: "ajax/checkToken.php",
				data: { 'current_token': current_token, 'refresh_token': refresh_token },
				success: function (data) {
					let returnOBJ = JSON.parse(data)
		
					if (returnOBJ.status) {
						if (returnOBJ.current_token) {
							localStorage.setItem('current_token', returnOBJ.current_token)
						}
						let login = returnOBJ.login_id
		
						$.ajax({
							type: "POST",
							url: "ajax/sessionSet.php",
							data: { 'login': login },
							success: function (data) {
								if (window.location.href.charAt(window.location.href.length - 1) == '/') {
									location.replace('dashboard.php')
								} else {
									if (data == 'false') {
										location.reload()
									}
								}
							}
						})
						setInterval(function () {
							$.ajax({
								type: "POST",
								url: "ajax/checkOrder.php",
								data: { 'login': login },
								success: function (data) {
									if (data != 'false' && data!= '') {
										document.getElementById('notificationContent').innerHTML = data
										document.getElementById("audio").play()
										document.getElementById('notificationLink').click()
									}
								}
							})
						}, 3000)
					} else {
						let thisURl = window.location.href
		
						if (thisURl.charAt(thisURl.length - 1) != '/') {
							let forgotPassword = new RegExp("forgot-password.php").test(thisURl)
							let verification = new RegExp("verification.php").test(thisURl)
							let changePassword = new RegExp("change-password.php").test(thisURl)
		
							if (!forgotPassword && !verification && !changePassword) {
								location.replace('./')
							}
						}
					}
				}
			})
		}, 500);
	} else{
		let thisURl = window.location.href
		
		if (thisURl.charAt(thisURl.length - 1) != '/') {
			let forgotPassword = new RegExp("forgot-password.php").test(thisURl)
			let verification = new RegExp("verification.php").test(thisURl)
			let changePassword = new RegExp("change-password.php").test(thisURl)

			if (!forgotPassword && !verification && !changePassword) {
				location.replace('./')
			}
		}
	}
})

function sessionSet(login_id, check = null) {
	$.ajax({
		type: "POST",
		url: "ajax/sessionSet.php",
		data: { 'login': login_id, 'check': check },
		success: function (data) {

		}
	})
	return true
}

// function loginCheck(e) {
// 	e.preventDefault()
// 	let user = document.getElementById('username')
// 	let pass = document.getElementById('password')

// 	if (user.value == '') {
// 		user.style.border = '1px solid red'
// 		shake(user)
// 	} else {
// 		user.style.border = '1px solid #bfc9d4'
// 		if (pass.value == '') {
// 			pass.style.border = '1px solid red'
// 			shake(pass)
// 		} else {
// 			pass.style.border = '1px solid #bfc9d4'
// 			$.ajax({
// 				type: "POST",
// 				url: "ajax/loginCheck.php",
// 				data: { 'username': user.value, 'password': pass.value },
// 				success: function (data) {
// 					console.log('data', data)
// 					let loginObj = JSON.parse(data)
// 					if (loginObj.status) {
// 						localStorage.setItem('current_token', loginObj.current_token)
// 						localStorage.setItem('refresh_token', loginObj.refresh_token)
// 						if (sessionSet(loginObj.login_id)) {
// 							if(parseInt(loginObj.control) === 9){
// 								location.replace('director-order.php')
// 							} else{
// 								location.replace('dashboard.php')
// 							}
// 						}
// 					} else {
// 						if (loginObj.message == 'Incorrect Password!') {
// 							document.getElementById('Message').innerHTML = loginObj.message
// 							user.style.border = '1px solid #bfc9d4'
// 							pass.style.border = '1px solid red'
// 							shake(pass)
// 						} else {
// 							document.getElementById('Message').innerHTML = loginObj.message
// 							user.style.border = '1px solid red'
// 							shake(user)
// 							pass.style.border = '1px solid #bfc9d4'
// 						}
// 					}
// 				}
// 			})
// 		}
// 	}
// }

function loginCheck(e) {
	e.preventDefault()
	let user = document.getElementById('username')
	let pass = document.getElementById('password')

	if (user.value == '') {
		user.style.border = '1px solid red'
		shake(user)
	} else {
		user.style.border = '1px solid #bfc9d4'
		if (pass.value == '') {
			pass.style.border = '1px solid red'
			shake(pass)
		} else {
			pass.style.border = '1px solid #bfc9d4'
			$.ajax({
				type: "POST",
				url: "ajax/loginCheck.php",
				data: { 'username': user.value, 'password': pass.value },
				success: function (data) {
					console.log('data', data)
					let loginObj = JSON.parse(data)
					if (loginObj.status) {
						localStorage.setItem('current_token', loginObj.current_token)
						localStorage.setItem('refresh_token', loginObj.refresh_token)
						if (sessionSet(loginObj.login_id)) {
							if(parseInt(loginObj.control) === 9){
								location.replace('director-order.php')
							} else{
								location.replace('dashboard.php')
							}
						}
					} else {
						if (loginObj.message == 'Incorrect Password!') {
							document.getElementById('Message').innerHTML = loginObj.message
							user.style.border = '1px solid #bfc9d4'
							pass.style.border = '1px solid red'
							shake(pass)
						} else {
							if (loginObj.message == 'Invalid Username!') {
								document.getElementById('Message').innerHTML = loginObj.message
								user.style.border = '1px solid red'
								shake(user)
								pass.style.border = '1px solid #bfc9d4'
							} else {
								document.getElementById('Message').innerHTML = loginObj.message
								document.getElementById('Message').style.color = 'red'
								document.getElementById('Message').style.fontWeight = '900'
								user.style.border = '1px solid red'
								shake(user)
								pass.style.border = '1px solid red' 
								shake(pass)
							}
						}
					}
				}
			})
		}
	}
}

function logOut(msg) {
	$.ajax({
		type: "POST",
		url: "ajax/logoutCheck.php",
		data: { 'username': 1, },
		success: function (data) {
			if (data == 'success') {
				localStorage.removeItem('current_token')
				localStorage.removeItem('refresh_token')
				if (msg != undefined) {
					location.replace('index.php?msg=' + msg)
				} else {
					location.replace('./')
				}
			}
		}
	})
}

function forgotPassword(e) {
	e.preventDefault()

	let email = document.getElementById('email')
	let msg = document.getElementById('Message')
	let sendOTPbtn = document.getElementById('sendOTPbtn')

	if (email.value == '') {
		email.style.border = '1px solid red'
		shake(email)
	} else {
		email.style.border = '1px solid #bfc9d4'
		sendOTPbtn.disabled = true

		$.ajax({
			type: "POST",
			url: "ajax/emailCheck.php",
			data: { 'email': email.value },
			success: function (data) {
				let responce = JSON.parse(data)
				if (responce.status == 'success') {
					if (sessionSet(responce.login_id, 1)) {
						location.replace('verification.php')
					}
				} else {
					msg.innerHTML = responce.message
					sendOTPbtn.disabled = false
				}
			}
		})
	}
}

function verifyOTP(e) {
	e.preventDefault()
	let otp = document.getElementById('otp')
	let message = document.getElementById('Message')
	let verifyBtn = document.getElementById('verifyBtn')

	message.innerHTML = ''

	if (otp.value == '') {
		otp.style.border = '1px solid red'
		shake(otp)
	} else {
		otp.style.border = '1px solid #bfc9d4'
		verifyBtn.disabled = true

		$.ajax({
			type: "POST",
			url: "ajax/verifyOTP.php",
			data: { 'otp': otp.value },
			success: function (data) {
				let responce = JSON.parse(data)

				if (responce.status == 'success') {
					if (sessionSet(responce.login_id)) {
						location.replace('change-password.php')
					}
				} else {
					otp.style.border = '1px solid red'
					shake(otp)
					message.innerHTML = responce.message
					sendOTPbtn.disabled = false
				}
			}
		})
	}
}

function changePassword(e, login_id) {
	e.preventDefault()
	let pass = document.getElementById('password')
	let repass = document.getElementById('retype-password')

	let message = document.getElementById('Message')
	message.innerHTML = ''

	if (pass.value == '') {
		pass.style.border = '1px solid red'
		shake(pass)
	} else {
		pass.style.border = '1px solid #bfc9d4'
		if (repass.value == '') {
			repass.style.border = '1px solid red'
			shake(repass)
		} else {
			repass.style.border = '1px solid #bfc9d4'
			if (pass.value == repass.value) {
				$.ajax({
					type: "POST",
					url: "ajax/changePassword.php",
					data: { 'password': pass.value, 'login_id':login_id },
					success: function (data) {
						let responce = JSON.parse(data)

						if (responce.status == 'success') {
							let msg = 'Password changed, Login to continue'
							logOut(msg)
						} else{
							location.replace('forgot-password.php')
						}
					}
				})
			} else {
				pass.style.border = '1px solid red'
				repass.style.border = '1px solid red'
				shake(pass)
				shake(repass)
				message.innerHTML = 'Password Mismatch'
			}
		}
	}
}

async function controlCheck(login_id) {
	return await $.ajax({
		type: "POST",
		url: "ajax/checkControl.php",
		data: { 'login_id': login_id }
	})
}

function cityCheck(id) {
	let name = document.getElementById('name' + id)
	let latitude = document.getElementById('latitude' + id)
	let longitude = document.getElementById('longitude' + id)
	let peack = document.getElementById('peack' + id)
	let peack_cmd = document.getElementById('peack_cmd' + id)

	if (name.value == '') {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (latitude.value == '') {
			latitude.style.border = '1px solid red'
			shake(latitude)
			return false
		} else {
			latitude.style.border = '1px solid #bfc9d4'
			if (longitude.value == '') {
				longitude.style.border = '1px solid red'
				shake(longitude)
				return false
			} else {
				longitude.style.border = '1px solid #bfc9d4'
				if (peack.value == "") {
					peack.style.border = '1px solid red'
					shake(peack)
					return false
				} else {
					peack.style.border = '1px solid #bfc9d4'
					if (peack_cmd.value == "") {
						peack_cmd.style.border = '1px solid red'
						shake(peack_cmd)
						return false
					} else {
						peack_cmd.style.border = '1px solid #bfc9d4'
						return true
					}
				}
			}
		}
	}
}

function addcityCheck(id) {
	let name = document.getElementById('name')
	let latitude = document.getElementById('latitude')
	let longitude = document.getElementById('longitude')
	let peack = document.getElementById('peack')
	let peack_cmd = document.getElementById('peack_cmd')

	if (name.value == '') {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (latitude.value == '') {
			latitude.style.border = '1px solid red'
			shake(latitude)
			return false
		} else {
			latitude.style.border = '1px solid #bfc9d4'
			if (longitude.value == '') {
				longitude.style.border = '1px solid red'
				shake(longitude)
				return false
			} else {
				longitude.style.border = '1px solid #bfc9d4'
				if (peack.value == "") {
					peack.style.border = '1px solid red'
					shake(peack)
					return false
				} else {
					peack.style.border = '1px solid #bfc9d4'
					return true
				}
			}
		}
	}
}

function areaCheck(e) {
	let name = document.getElementById('name')
	let radius = document.getElementById('radius')
	let controller = document.getElementById('controller_name')
	let phone = document.getElementById('controller_phone')
	let address = document.getElementById('controller_address')
	let username = document.getElementById('username')
	let password = document.getElementById('password')
	let retype = document.getElementById('retype')
	let latitude = document.getElementById('latitude')
	let longitude = document.getElementById('longitude')
	let ErrorMes = document.getElementById('ErrorMes')

	if (name.value == '') {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (controller.value == '') {
			controller.style.border = '1px solid red'
			shake(controller)
			return false
		} else {
			controller.style.border = '1px solid #bfc9d4'
			if (phone.value == '') {
				phone.style.border = '1px solid red'
				shake(phone)
				return false
			} else {
				phone.style.border = '1px solid #bfc9d4'
				if (address.value == '') {
					address.style.border = '1px solid red'
					shake(address)
					return false
				} else {
					address.style.border = '1px solid #bfc9d4'
					if (radius.value == '') {
						radius.style.border = '1px solid red'
						shake(radius)
						return false
					} else {
						radius.style.border = '1px solid #bfc9d4'
						if (username.value == '') {
							username.style.border = '1px solid red'
							shake(username)
							return false
						} else {
							username.style.border = '1px solid #bfc9d4'
							if (password.value == '') {
								password.style.border = '1px solid red'
								shake(password)
								return false
							} else {
								password.style.border = '1px solid #bfc9d4'
								if (retype.value == '') {
									retype.style.border = '1px solid red'
									shake(retype)
									return false
								} else {
									retype.style.border = '1px solid #bfc9d4'
									if (password.value != retype.value) {
										password.style.border = '1px solid red'
										retype.style.border = '1px solid red'
										shake(password)
										shake(retype)
										return false
									} else {
										if (latitude.value == '') {
											latitude.style.border = '1px solid red'
											shake(latitude)
											return false
										} else {
											latitude.style.border = '1px solid #bfc9d4'
											if (longitude.value == '') {
												longitude.style.border = '1px solid red'
												shake(longitude)
												return false
											} else {
												longitude.style.border = '1px solid #bfc9d4'
												if (ErrorMes.innerHTML != 'Available') {
													shake(ErrorMes)
													return false
												} else {
													return true
												}
											}
										}
									}
								}
							}
						}
					}
				}
			}
		}
	}
}

function cityMap(id) {
	let mapId = 'map' + id
	$.ajax({
		type: "POST",
		url: "ajax/getCityMap.php",
		data: { 'city_id': id },
		success: function (data) {

			let mapData = JSON.parse(data)

			var cities = L.layerGroup()
			var mbUrl = 'https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw'
			var grayscale = L.tileLayer(mbUrl, { id: 'mapbox/light-v9', tileSize: 512, zoomOffset: -1, })

			var baseLayers = {
				"Grayscale": grayscale
			}

			var overlays = {
				"Cities": cities
			}

			var map = L.map(mapId, {
				center: [mapData.city.city_latitude, mapData.city.city_longitude],
				zoom: 1,
				layers: [grayscale, cities]
			})

			L.control.layers(baseLayers, overlays).addTo(map)

			L.marker([mapData.city.city_latitude, mapData.city.city_longitude]).addTo(cities).bindPopup(mapData.city.city_name)
		}
	})
}

function serviceStatus(service_id, city_id) {
	$.ajax({
		type: "POST",
		url: "ajax/serviceStatus.php",
		data: { 'service_id': service_id, 'city_id': city_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + service_id).checked) {
					document.getElementById('status' + service_id).checked = false
				} else {
					document.getElementById('status' + service_id).checked = true
				}
			}
		}
	})
}

function checkUsername(user_name, login_id) {
	let ErrorTag
	if (login_id == undefined) {
		ErrorTag = document.getElementById('ErrorMes')
	} else {
		ErrorTag = document.getElementById('ErrorMes' + login_id)
	}

	if (user_name != '') {
		$.ajax({
			type: "POST",
			url: "ajax/checkAdmin.php",
			data: { 'user_name': user_name, 'login_id': login_id },
			success: function (data) {
				let responce = JSON.parse(data)
				if (responce.status == true) {
					ErrorTag.innerHTML = "Already Exist"
					ErrorTag.style.color = "red"
				} else {
					ErrorTag.innerHTML = "Available"
					ErrorTag.style.color = "green"
				}

			}
		})
	} else {
		ErrorTag.innerHTML = ""
	}
}

function checkPhone(user_phone, login_id) {
	let ErrorTag
	if (login_id == undefined) {
		ErrorTag = document.getElementById('PhoneErrorMes')
	} else {
		ErrorTag = document.getElementById('PhoneErrorMes' + login_id)
	}
	if (user_phone != '') {
		$.ajax({
			type: "POST",
			url: "ajax/checkPhone.php",
			data: { 'user_phone': user_phone, 'login_id': login_id },
			success: function (data) {
				let responce = JSON.parse(data)
				if (responce.status == true) {
					ErrorTag.innerHTML = "Already Exist"
					ErrorTag.style.color = "red"
				} else {
					ErrorTag.innerHTML = "Available"
					ErrorTag.style.color = "green"
				}
			}
		})
	} else {
		ErrorTag.innerHTML = ""
	}
}

function addOwner(login_id) {
	let name = document.getElementById('name' + login_id)
	let phone = document.getElementById('phone' + login_id)
	let user = document.getElementById('username' + login_id)
	let userError = document.getElementById('ErrorMes' + login_id)
	let phoneError = document.getElementById('PhoneErrorMes' + login_id)
	let pass = document.getElementById('password')
	let retypepassword = document.getElementById('retypepassword')

	if (name.value == '') {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (user.value == '') {
			user.style.border = '1px solid red'
			shake(user)
			return false
		} else {
			user.style.border = '1px solid #bfc9d4'
			if (userError.innerHTML != 'Available') {
				user.style.border = '1px solid red'
				shake(user)
				return false
			} else {
				user.style.border = '1px solid #bfc9d4'
				if (phone.value == '') {
					phone.style.border = '1px solid red'
					shake(phone)
					return false
				} else {
					phone.style.border = '1px solid #bfc9d4'
					if (phoneError.innerHTML != 'Available') {
						phone.style.border = '1px solid red'
						shake(phone)
						return false
					} else {
						if (login_id == undefined) {
							if (pass.value == '') {
								pass.style.border = '1px solid red'
								shake(pass)
								return false
							} else {
								pass.style.border = '1px solid #bfc9d4'
								if (retypepassword.value == '') {
									retypepassword.style.border = '1px solid red'
									shake(retypepassword)
									return false
								} else {
									retypepassword.style.border = '1px solid #bfc9d4'
									if (pass.value != retypepassword.value) {
										pass.style.border = '1px solid red'
										retypepassword.style.border = '1px solid red'
										shake(pass)
										shake(retypepassword)
										return false
									}
								}
							}
						} else {
							return true
						}
					}
				}
			}
		}
	}
}

function changePasswordLogin(login_id) {
	let pass = document.getElementById('password' + login_id)
	let retypepassword = document.getElementById('retypePassword' + login_id)

	if (pass.value == '') {
		pass.style.border = '1px solid red'
		shake(pass)
		return false
	} else {
		pass.style.border = '1px solid #bfc9d4'
		if (retypepassword.value == '') {
			retypepassword.style.border = '1px solid red'
			shake(retypepassword)
			return false
		} else {
			retypepassword.style.border = '1px solid #bfc9d4'
			if (pass.value != retypepassword.value) {
				pass.style.border = '1px solid red'
				retypepassword.style.border = '1px solid red'
				shake(pass)
				shake(retypepassword)
				return false
			}
		}
	}
}

function checkService(service_name, service_id) {
	let ErrorTag
	if (service_id == undefined) {
		ErrorTag = document.getElementById('errorMsg')
	} else {
		ErrorTag = document.getElementById('editErrorMsg' + service_id)
	}
	$.ajax({
		type: "POST",
		url: "ajax/checkService.php",
		data: { 'service_name': service_name, 'service_id': service_id },
		success: function (data) {
			let responce = JSON.parse(data)

			if (responce.status == true) {
				ErrorTag.innerHTML = "Already Exist"
				ErrorTag.style.color = "red"
			} else {
				ErrorTag.innerHTML = "Available"
				ErrorTag.style.color = "green"
			}

		}
	})
}

function serviceCheck(event, service_id) {
	let name
	let errorMsg

	if (service_id == undefined) {
		name = document.getElementById('name')
		errorMsg = document.getElementById('errorMsg')
	} else {
		name = document.getElementById('name' + service_id)
		errorMsg = document.getElementById('editErrorMsg' + service_id)
	}

	if (name.value == '') {
		name.style.border = '1px solid red'
		shake(name)
		event.preventDefault()
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (errorMsg.innerHTML == 'Already Exist') {
			name.style.border = '1px solid red'
			shake(name)
			event.preventDefault()
		} else {
			name.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function adminValidation() {
	let admin_name = document.getElementById('name')
	let user_name = document.getElementById('user_name')
	let phone = document.getElementById('phone')
	let city = document.getElementById('city')
	let password = document.getElementById('password')
	let re_password = document.getElementById('re_password')
	let address = document.getElementById('address')
	let PasswordError = document.getElementById('PasswordError')
	let ErrorMes = document.getElementById('ErrorMes')
	let PhoneErrorMes = document.getElementById('PhoneErrorMes')

	if (admin_name.value == "") {
		admin_name.style.border = '1px solid red'
		shake(admin_name)
		return false
	} else {
		admin_name.style.border = '1px solid #bfc9d4'
		if (user_name.value == "") {
			user_name.style.border = '1px solid red'
			shake(user_name)
			return false
		} else {
			user_name.style.border = '1px solid #bfc9d4'
			if (ErrorMes.innerHTML == "Already Exist") {
				user_name.style.border = '1px solid red'
				shake(user_name)
				return false
			} else {
				user_name.style.border = '1px solid #bfc9d4'
				if (phone.value == "") {
					phone.style.border = '1px solid red'
					shake(phone)
					return false
				} else {
					phone.style.border = '1px solid #bfc9d4'
					if (PhoneErrorMes.innerHTML == "Already Exist") {
						phone.style.border = '1px solid red'
						shake(phone)
						return false
					} else {
						phone.style.border = '1px solid #bfc9d4'
						if (city.value == "") {
							city.style.border = '1px solid red'
							shake(city)
							return false
						} else {
							city.style.border = '1px solid #bfc9d4'
							if (password.value == "") {
								password.style.border = '1px solid red'
								shake(password)
								return false
							} else {
								password.style.border = '1px solid #bfc9d4'
								if (re_password.value == "") {
									re_password.style.border = '1px solid red'
									shake(re_password)
									return false
								} else {
									re_password.style.border = '1px solid #bfc9d4'
									if (address.value == "") {
										address.style.border = '1px solid red'
										shake(address)
										return false
									} else {
										address.style.border = '1px solid #bfc9d4'

										if (password.value != re_password.value) {
											password.style.border = '1px solid red'
											re_password.style.border = '1px solid red'
											shake(password)
											shake(re_password)
											PasswordError.innerHTML = "Password Mismatch"
											PasswordError.style.color = "red"
											return false
										} else {
											password.style.border = '1px solid #bfc9d4'
											re_password.style.border = '1px solid #bfc9d4'
											PasswordError.innerHTML = ""
											return true
										}
									}
								}
							}
						}
					}
				}
			}
		}
	}
}

function adminUpdateValidation(login_id) {
	let admin_name = document.getElementById('name' + login_id)
	let user_name = document.getElementById('user_name' + login_id)
	let phone = document.getElementById('phone' + login_id)
	let city = document.getElementById('city' + login_id)
	let address = document.getElementById('address' + login_id)

	if (admin_name.value == "") {
		admin_name.style.border = '1px solid red'
		shake(admin_name)
		return false
	} else {
		admin_name.style.border = '1px solid #bfc9d4'
		if (user_name.value == "") {
			user_name.style.border = '1px solid red'
			shake(user_name)
			return false
		} else {
			user_name.style.border = '1px solid #bfc9d4'
			if (phone.value == "") {
				phone.style.border = '1px solid red'
				shake(phone)
				return false
			} else {
				phone.style.border = '1px solid #bfc9d4'
				if (city.value == "") {
					city.style.border = '1px solid red'
					shake(city)
					return false
				} else {
					city.style.border = '1px solid #bfc9d4'
					if (address.value == "") {
						address.style.border = '1px solid red'
						shake(address)
						return false
					} else {
						address.style.border = '1px solid #bfc9d4'
						return true
					}
				}
			}
		}
	}
}

function checkadminpassword(login_id) {
	let password = document.getElementById('password' + login_id)
	let re_password = document.getElementById('re_password' + login_id)
	let ErroMsg = document.getElementById('ErroMsg' + login_id)
	if (password.value == "") {
		password.style.border = '1px solid red'
		shake(password)
		return false
	} else {
		password.style.border = '1px solid #bfc9d4'
		if (re_password.value == "") {
			re_password.style.border = '1px solid red'
			shake(re_password)
			return false
		} else {
			if (password.value != re_password.value) {
				ErroMsg.innerHTML = "Password Mismatch"
				return false
			} else {
				$.ajax({
					type: "POST",
					url: "ajax/changePassword.php",
					data: { 'password': password.value, 'login_id': login_id },
					success: function (data) {
						let responce = JSON.parse(data)
						if (responce.status == 'success') {
							location.replace('shop.php?msg=Password changed!')
						}
					}
				})
			}
		}
	}
}

function checkAccountPassword(login_id) {
	let password = document.getElementById('password' + login_id)
	let re_password = document.getElementById('re_password' + login_id)
	let ErroMsg = document.getElementById('ErroMsg' + login_id)
	if (password.value == "") {
		password.style.border = '1px solid red'
		shake(password)
		return false
	} else {
		password.style.border = '1px solid #bfc9d4'
		if (re_password.value == "") {
			re_password.style.border = '1px solid red'
			shake(re_password)
			return false
		} else {
			if (password.value != re_password.value) {
				ErroMsg.innerHTML = "Password Mismatch"
				return false
			} else {
				$.ajax({
					type: "POST",
					url: "ajax/changePassword.php",
					data: { 'password': password.value, 'login_id': login_id },
					success: function (data) {
						let responce = JSON.parse(data)
						if (responce.status == 'success') {
							location.replace('create_account.php?msg=Password changed!')
						}
					}
				})
			}
		}
	}
}

function shopCheck() {
	let user = document.getElementById('username')
	let pass = document.getElementById('password')
	let retypepassword = document.getElementById('retypepassword')
	let Error = document.getElementById('Error')

	Error.innerHTML = ''

	if (ErrorMes.innerHTML == "Already Exist") {
		user.style.border = '1px solid red'
		shake(user)
		Error.innerHTML = 'Username exist!'
		return false
	} else {
		user.style.border = '1px solid #bfc9d4'
		if (pass.value != retypepassword.value) {
			pass.style.border = '1px solid red'
			retypepassword.style.border = '1px solid red'
			shake(pass)
			shake(retypepassword)
			Error.innerHTML = '*Password mismatch'
			return false
		} else {
			pass.style.border = '1px solid #bfc9d4'
			retypepassword.style.border = '1px solid #bfc9d4'
		}
	}
}

function categoryValidate(value, login_id, category_id) {
	if (category_id == undefined) {
		category_id = ''
	}
	let ErrorMes = document.getElementById('ErrorMes' + category_id)
	ErrorMes.innerHTML = ''
	if (value != '') {
		$.ajax({
			type: "POST",
			url: "ajax/categoryCheck.php",
			data: { 'category_name': value, 'login_id': login_id, 'category_id': category_id },
			success: function (data) {
				let responce = JSON.parse(data)
				if (responce.status == false) {
					ErrorMes.innerHTML = 'Category exist!'
				} else {
					ErrorMes.innerHTML = 'Available'
				}
			}
		})
	}
}

function categoryCheck(category_id) {
	if (category_id == undefined) {
		category_id = ''
	}
	let name = document.getElementById('name' + category_id)
	let image = document.getElementById('image' + category_id)
	let ErrorMes = document.getElementById('ErrorMes' + category_id)

	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (ErrorMes.innerHTML == "Category exist!") {
			name.style.border = '1px solid red'
			shake(name)
			return false
		} else {
			name.style.border = '1px solid #bfc9d4'
			if (image.value == "") {
				image.style.border = '1px solid red'
				shake(image)
				return false
			}
		}
	}
}

function categoryStatus(category_id) {
	$.ajax({
		type: "POST",
		url: "ajax/categoryStatus.php",
		data: { 'category_id': category_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + category_id).checked) {
					document.getElementById('status' + category_id).checked = false
				} else {
					document.getElementById('status' + category_id).checked = true
				}
			}
		}
	})
}

function userloginStatus(user_id) {
	$.ajax({
		type: "POST",
		url: "ajax/userloginStatus.php",
		data: { 'user_id': user_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + user_id).checked) {
					document.getElementById('status' + user_id).checked = false
				} else {
					document.getElementById('status' + user_id).checked = true
				}
			}
		}
	})
}

function arrangeCategory(category_id, value) {
	$.ajax({
		type: "POST",
		url: "ajax/arrangeCategory.php",
		data: { 'category_id': category_id, 'value': value },
		success: function (data) {
			return data
		}
	})
}

function checkTiming() {
	let timing_name = document.getElementById('name')

	if (timing_name.value == "") {
		timing_name.style.border = '1px solid red'
		shake(timing_name)
		return false
	} else {
		timing_name.style.border = '1px solid #bfc9d4'
		return true
	}
}

function editcheckTiming(id) {
	let timing_name = document.getElementById('name' + id)

	if (timing_name.value == "") {
		timing_name.style.border = '1px solid red'
		shake(timing_name)
		return false
	} else {
		timing_name.style.border = '1px solid #bfc9d4'
		return true
	}
}

function checkAddon() {
	let name = document.getElementById('name')
	let price = document.getElementById('price')

	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (price.value == "") {
			price.style.border = '1px solid red'
			shake(price)
			return false
		} else {
			price.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function editcheckAddon(id) {
	let name = document.getElementById('name' + id)
	let price = document.getElementById('price' + id)

	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (price.value == "") {
			price.style.border = '1px solid red'
			shake(price)
			return false
		} else {
			price.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function addonStatus(addon_id) {
	$.ajax({
		type: "POST",
		url: "ajax/addonStatus.php",
		data: { 'addon_id': addon_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + addon_id).checked) {
					document.getElementById('status' + addon_id).checked = false
				} else {
					document.getElementById('status' + addon_id).checked = true
				}
			}
		}
	})
}

function cityStatus(city_id) {
	$.ajax({
		type: "POST",
		url: "ajax/cityStatus.php",
		data: { 'city_id': city_id },
		success: function (data) {
			console.log(data);
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + city_id).checked) {
					document.getElementById('status' + city_id).checked = false
				} else {
					document.getElementById('status' + city_id).checked = true
				}
			}
		}
	})
}

function areaStatus(area_id) {
	$.ajax({
		type: "POST",
		url: "ajax/areaStatus.php",
		data: { 'area_id': area_id },
		success: function (data) {
			console.log(data);
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + area_id).checked) {
					document.getElementById('status' + area_id).checked = false
				} else {
					document.getElementById('status' + area_id).checked = true
				}
			}
		}
	})
}

function productRecommendedStatus(product_id) {
	$.ajax({
		type: "POST",
		url: "ajax/productRecommend.php",
		data: { 'product_id': product_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + product_id).checked) {
					document.getElementById('status' + product_id).checked = false
				} else {
					document.getElementById('status' + product_id).checked = true
				}
			}
		}
	})
}
function tommorrowdelivery(product_id) {
	$.ajax({
		type: "POST",
		url: "ajax/tomorrowDelivery.php",
		data: { 'product_id': product_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('productdealStatus' + product_id).checked) {
					document.getElementById('productdealStatus' + product_id).checked = false
				} else {
					document.getElementById('productdealStatus' + product_id).checked = true
				}
			}
		}
	})
}

function productStatus(product_id) {
	$.ajax({
		type: "POST",
		url: "ajax/productStatus.php",
		data: { 'product_id': product_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + product_id).checked) {
					document.getElementById('status' + product_id).checked = false
				} else {
					document.getElementById('status' + product_id).checked = true
				}
			}
		}
	})
}

function productDisable(product_id) {
	$.ajax({
		type: "POST",
		url: "ajax/productDisable.php",
		data: { 'product_id': product_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('productDisable' + product_id).checked) {
					document.getElementById('productDisable' + product_id).checked = false
				} else {
					document.getElementById('productDisable' + product_id).checked = true
				}
			}
		}
	})
}

function buy1Get1Status(product_id) {
	$.ajax({
		type: "POST",
		url: "ajax/buy1Get1Status.php",
		data: { 'product_id': product_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('buy1get1status' + product_id).checked) {
					document.getElementById('buy1get1status' + product_id).checked = false
				} else {
					document.getElementById('buy1get1status' + product_id).checked = true
				}
			}
		}
	})
}

function comboStatus(combo_id) {
	$.ajax({
		type: "POST",
		url: "ajax/combostatus.php",
		data: { 'combo_id': combo_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('combo_status' + combo_id).checked) {
					document.getElementById('combo_status' + combo_id).checked = false
				} else {
					document.getElementById('combo_status' + combo_id).checked = true
				}
			}
		}
	})
}

function offerStatus(offer_id) {
	$.ajax({
		type: "POST",
		url: "ajax/offerStatus.php",
		data: { 'offer_id': offer_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('offer_status' + offer_id).checked) {
					document.getElementById('offer_status' + offer_id).checked = false
				} else {
					document.getElementById('offer_status' + offer_id).checked = true
				}
			}
		}
	})
}

function offerinappStatus(offer_id) {
	$.ajax({
		type: "POST",
		url: "ajax/offerInApp.php",
		data: { 'offer_id': offer_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('inappstatus' + offer_id).checked) {
					document.getElementById('inappstatus' + offer_id).checked = false
				} else {
					document.getElementById('inappstatus' + offer_id).checked = true
				}
			}
		}
	})
}

function firstorderStatus(offer_id) {
	$.ajax({
		type: "POST",
		url: "ajax/firstorderStatus.php",
		data: { 'offer_id': offer_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('firstorderstatus' + offer_id).checked) {
					document.getElementById('firstorderstatus' + offer_id).checked = false
				} else {
					document.getElementById('firstorderstatus' + offer_id).checked = true
				}
			}
		}
	})
}

function deliverychargeStatus(offer_id) {
	$.ajax({
		type: "POST",
		url: "ajax/deliverychargeStatus.php",
		data: { 'offer_id': offer_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('deliverychargestatus' + offer_id).checked) {
					document.getElementById('deliverychargestatus' + offer_id).checked = false
				} else {
					document.getElementById('deliverychargestatus' + offer_id).checked = true
				}
			}
		}
	})
}

function offershopStatus(offer_id) {
	$.ajax({
		type: "POST",
		url: "ajax/offershopApp.php",
		data: { 'offer_id': offer_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('forappstatus' + offer_id).checked) {
					document.getElementById('forappstatus' + offer_id).checked = false
				} else {
					document.getElementById('forappstatus' + offer_id).checked = true
				}
			}
		}
	})
}

function productdealStatus(product_id) {
	$.ajax({
		type: "POST",
		url: "ajax/productdealStatus.php",
		data: { 'product_id': product_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('productdealStatus' + product_id).checked) {
					document.getElementById('productdealStatus' + product_id).checked = false
				} else {
					document.getElementById('productdealStatus' + product_id).checked = true
				}
			}
		}
	})
}

function exclusiveStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/exclusiveStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('exclusive' + shop_id).checked) {
					document.getElementById('exclusive' + shop_id).checked = false
				} else {
					document.getElementById('exclusive' + shop_id).checked = true
				}
			}
		}
	})
}

function popularStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/popularStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('popularStatus' + shop_id).checked) {
					document.getElementById('popularStatus' + shop_id).checked = false
				} else {
					document.getElementById('popularStatus' + shop_id).checked = true
				}
			}
		}
	})
}

function topBrandStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/topBrandStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('topBrand' + shop_id).checked) {
					document.getElementById('topBrand' + shop_id).checked = false
				} else {
					document.getElementById('topBrand' + shop_id).checked = true
				}
			}
		}
	})
}

function shopNoDeliveryChargeStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/shopNoDeliveryChargeStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('shop_no_delivery_charge_status' + shop_id).checked) {
					document.getElementById('shop_no_delivery_charge_status' + shop_id).checked = false
				} else {
					document.getElementById('shop_no_delivery_charge_status' + shop_id).checked = true
				}
			}
		}
	})
}

function pickupStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/pickupStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + shop_id).checked) {
					document.getElementById('status' + shop_id).checked = false
				} else {
					document.getElementById('status' + shop_id).checked = true
				}
			}
		}
	})
}

function shoploginStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/shoploginStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('login_status' + shop_id).checked) {
					document.getElementById('login_status' + shop_id).checked = false
				} else {
					document.getElementById('login_status' + shop_id).checked = true
				}
			}
		}
	})
}

function shopStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/shopStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('shop_status' + shop_id).checked) {
					document.getElementById('shop_status' + shop_id).checked = false
				} else {
					document.getElementById('shop_status' + shop_id).checked = true
				}
			}
		}
	})
}

function checkCombo(combo_name) {
	$.ajax({
		type: "POST",
		url: "ajax/comboCheck.php",
		data: { 'combo_name': combo_name },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('errorMsg').innerHTML = "Combo Name Already Exist"
				document.getElementById('errorMsg').style.color = "red"
			} else {
				document.getElementById('errorMsg').innerHTML = "Combo Name Available"
				document.getElementById('errorMsg').style.color = "green"
			}
		}
	})
}

function editcheckCombo(combo_name, combo_id) {
	$.ajax({
		type: "POST",
		url: "ajax/comboCheck.php",
		data: { 'combo_name': combo_name, 'combo_id': combo_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('editErrorMsg' + combo_id).innerHTML = "Combo Name Already Exist"
				document.getElementById('editErrorMsg' + combo_id).style.color = "red"
			} else {
				document.getElementById('editErrorMsg' + combo_id).innerHTML = "Combo Name Available"
				document.getElementById('editErrorMsg' + combo_id).style.color = "green"
			}
		}
	})
}

function comboCheck() {
	let combo_name = document.getElementById('combo_name')
	let combo_image = document.getElementById('combo_image')
	let combo_product = document.getElementById('combo_product')
	let combo_price = document.getElementById('combo_price')

	if (combo_name.value == "") {
		combo_name.style.border = '1px solid red'
		shake(combo_name)
		return false
	} else {
		combo_name.style.border = '1px solid #bfc9d4'
		if (combo_image.value == "") {
			combo_image.style.border = '1px solid red'
			shake(combo_image)
			return false
		} else {
			combo_image.style.border = '1px solid #bfc9d4'
			if (combo_price.value == "") {
				combo_price.style.border = '1px solid red'
				shake(combo_price)
				return false
			} else {
				combo_price.style.border = '1px solid #bfc9d4'
				return true
			}
		}
	}
}

function editcomboCheck(combo_id) {
	let combo_name = document.getElementById('combo_name' + combo_id)
	let combo_image = document.getElementById('combo_image' + combo_id)
	let combo_price = document.getElementById('combo_price' + combo_id)
	let city = document.getElementById('city' + combo_id)

	if (combo_name.value == "") {
		combo_name.style.border = '1px solid red'
		shake(combo_name)
		return false
	} else {
		combo_name.style.border = '1px solid #bfc9d4'
		if (combo_image.value == "") {
			combo_image.style.border = '1px solid red'
			shake(combo_image)
			return false
		} else {
			combo_image.style.border = '1px solid #bfc9d4'
			if (combo_price.value == "") {
				combo_price.style.border = '1px solid red'
				shake(combo_price)
				return false
			} else {
				combo_price.style.border = '1px solid #bfc9d4'
				if (city.value == "") {
					city.style.border = '1px solid red'
					shake(city)
					return false
				} else {
					city.style.border = '1px solid #bfc9d4'
					return true
				}
			}
		}
	}
}

function comboOffer() {
	let coupon_code = document.getElementById('coupon_code')
	let minimum_order = document.getElementById('minimum_order')


	if (coupon_code.value == "") {
		coupon_code.style.border = '1px solid red'
		shake(coupon_code)
		return false
	} else {
		coupon_code.style.border = '1px solid #bfc9d4'
		if (minimum_order.value == "") {
			minimum_order.style.border = '1px solid red'
			shake(coupon_code)
			return false
		} else {
			minimum_order.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function checkOfferName(value) {
	$.ajax({
		type: "POST",
		url: "ajax/CheckOffer.php",
		data: { 'offer_name': value },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('errorMsg').innerHTML = "Coupon Code Already Exist"
				document.getElementById('errorMsg').style.color = "red"
			} else {
				document.getElementById('errorMsg').innerHTML = "Coupon Code Available"
				document.getElementById('errorMsg').style.color = "green"
			}
		}
	})
}

function editcheckOfferName(value, offer_id) {
	$.ajax({
		type: "POST",
		url: "ajax/CheckOffer.php",
		data: { 'offer_name': value, 'offer_id': offer_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('editErrorMsg' + offer_id).innerHTML = "Coupon Code Already Exist"
				document.getElementById('editErrorMsg' + offer_id).style.color = "red"
			} else {
				document.getElementById('editErrorMsg' + offer_id).innerHTML = "Coupon Code Available"
				document.getElementById('editErrorMsg' + offer_id).style.color = "green"
			}
		}
	})
}

function setFlat() {
	document.getElementById('flat_amount').value = 0
}

function setPercentage() {
	document.getElementById('percentage').value = "0"
	document.getElementById('maximum_discount').value = "0"
	let minimum_order_amount = document.getElementById('minimum_order').value
	let flat_amount = document.getElementById('flat_amount').value

	if (flat_amount >= minimum_order_amount) {
		document.getElementById('flat_amount_error').innerHTML = "Invalid flat amount"
	} else {
		document.getElementById('flat_amount_error').innerHTML = ""
	}
}

function controlsCheck() {
	let maximum_distance = document.getElementById('maximum_distance')
	let pick_delivery_charge = document.getElementById('pick_delivery_charge')
	let upto_km = document.getElementById('upto_km')
	let extra_charge = document.getElementById('extra_charge')
	let first_mile_charge = document.getElementById('first_mile_charge')
	let last_mile_charge = document.getElementById('last_mile_charge')

	if (maximum_distance.value == "") {
		maximum_distance.style.border = '1px solid red'
		shake(maximum_distance)
		return false
	} else {
		maximum_distance.style.border = '1px solid #bfc9d4'
		if (pick_delivery_charge.value == "") {
			pick_delivery_charge.style.border = '1px solid red'
			shake(pick_delivery_charge)
			return false
		} else {
			pick_delivery_charge.style.border = '1px solid #bfc9d4'
			if (upto_km.value == "") {
				upto_km.style.border = '1px solid red'
				shake(upto_km)
				return false
			} else {
				upto_km.style.border = '1px solid #bfc9d4'
				if (extra_charge.value == "") {
					extra_charge.style.border = '1px solid red'
					shake(extra_charge)
					return false
				} else {
					extra_charge.style.border = '1px solid #bfc9d4'
					if (pick_delivery_charge.value == "") {
						pick_delivery_charge.style.border = '1px solid red'
						shake(pick_delivery_charge)
						return false
					} else {
						pick_delivery_charge.style.border = '1px solid #bfc9d4'
						if (first_mile_charge.value == "") {
							first_mile_charge.style.border = '1px solid red'
							shake(first_mile_charge)
							return false
						} else {
							first_mile_charge.style.border = '1px solid #bfc9d4'
							if (last_mile_charge.value == "") {
								last_mile_charge.style.border = '1px solid red'
								shake(last_mile_charge)
								return false
							} else {
								last_mile_charge.style.border = '1px solid #bfc9d4'
								return true
							}
						}
					}
				}
			}
		}
	}
}

function getShops() {
	let city = document.getElementById('city').options
	let cityIDArray = []

	for (let i = 0; i < city.length; i++) {
		if (city[i].selected) {
			cityIDArray.push(city[i].value)
		}
	}

	$.ajax({
		type: "POST",
		url: "ajax/getCity.php",
		data: { 'city': cityIDArray },
		success: function (data) {
			let jsonOut = JSON.parse(data)
			document.getElementById('shops').innerHTML = jsonOut.inner
			document.getElementById('shopload').innerHTML = jsonOut.outer
		}
	})
}
function editGetShops(id) {
	let city = document.getElementById('city' + id).options
	let cityIDArray = []

	for (let i = 0; i < city.length; i++) {
		if (city[i].selected) {
			cityIDArray.push(city[i].value)
		}
	}

	$.ajax({
		type: "POST",
		url: "ajax/getCity.php",
		data: { 'city': cityIDArray },
		success: function (data) {
			const selectedElement = document.querySelectorAll(`[data-id='shops${id}']`)

			selectedElement[0].title = 'Select Shop'
			selectedElement[0].children[0].innerHTML = 'Select Shop'

			let jsonOut = JSON.parse(data)
			console.log(jsonOut)
			document.getElementById('shops' + id).innerHTML = jsonOut.inner
			document.getElementById('shopload' + id).innerHTML = jsonOut.outer
		}
	})
}

function unitCheck() {
	let name = document.getElementById('name')
	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		return true
	}
}

function preordershopCheck() {
	let shop = document.getElementById('shop')
	if (shop.value == "") {
		shop.style.border = '1px solid red'
		shake(shop)
		return false
	} else {
		shop.style.border = '1px solid #bfc9d4'
		return true
	}
}

function editunitCheck(unit_id) {
	let name = document.getElementById('name' + unit_id)
	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		return true
	}
}

function unitValidate(val) {
	$.ajax({
		type: "POST",
		url: "ajax/Checkunit.php",
		data: { 'unit_name': val },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('ErrorMes').innerHTML = "Unit Name Already Exist"
				document.getElementById('ErrorMes').style.color = "red"
			} else {
				document.getElementById('ErrorMes').innerHTML = "Unit Name Available"
				document.getElementById('ErrorMes').style.color = "green"
			}
		}
	})
}

function editUnitValidate(val, id) {
	$.ajax({
		type: "POST",
		url: "ajax/Checkunit.php",
		data: { 'unit_name': val, 'unit_id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('ErrorMes' + id).innerHTML = "Unit Name Already Exist"
				document.getElementById('ErrorMes' + id).style.color = "red"
			} else {
				document.getElementById('ErrorMes' + id).innerHTML = "Unit Name Available"
				document.getElementById('ErrorMes' + id).style.color = "green"
			}
		}
	})
}

var shake = function (element, magnitude = 16) {
	var shakingElements = []
	var tiltAngle = 1
	var counter = 1
	var numberOfShakes = 15
	var startX = 0, startY = 0, startAngle = 0
	var magnitudeUnit = magnitude / numberOfShakes
	var randomInt = (min, max) => {
		return Math.floor(Math.random() * (max - min + 1)) + min
	}
	if (shakingElements.indexOf(element) === -1) {
		shakingElements.push(element)
		upAndDownShake()
	}
	function upAndDownShake() {
		if (counter < numberOfShakes) {
			element.style.transform = 'translate(' + startX + 'px, ' + startY + 'px)'
			magnitude -= magnitudeUnit
			var randomX = randomInt(-magnitude, magnitude)
			var randomY = randomInt(-magnitude, magnitude)
			element.style.transform = 'translate(' + randomX + 'px, ' + randomY + 'px)'
			counter += 1
			requestAnimationFrame(upAndDownShake)
		}
		if (counter >= numberOfShakes) {
			element.style.transform = 'translate(' + startX + ', ' + startY + ')'
			shakingElements.splice(shakingElements.indexOf(element), 1)
		}
	}
}

function getVariation(product_id, place) {
	$.ajax({
		type: "POST",
		url: "ajax/getVariation.php",
		data: { 'product_id': product_id },
		beforeSend: function () {
			$("#variation" + place).addClass("loader")
		},
		success: function (data) {
			$("#variation" + place).html(data)
			$("#variation" + place).removeClass("loader")
		}
	})
}

function newsCheck() {
	let body = document.getElementById('body')
	let image = document.getElementById('image')

	if (body.value == "") {
		body.style.border = '1px solid red'
		shake(body)
		return false
	} else {
		body.style.border = '1px solid #bfc9d4'
		if (image.value == "") {
			image.style.border = '1px solid red'
			shake(image)
			return false
		} else {
			image.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function editnewsCheck(id) {
	let body = document.getElementById('body' + id)
	let image = document.getElementById('image' + id)

	if (body.value == "") {
		body.style.border = '1px solid red'
		shake(body)
		return false
	} else {
		body.style.border = '1px solid #bfc9d4'
		if (image.value == "") {
			image.style.border = '1px solid red'
			shake(image)
			return false
		} else {
			image.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function splashbannerCheck() {
	let title = document.getElementById('title')
	let body = document.getElementById('body')
	let image = document.getElementById('image')

	if (title.value == "") {
		title.style.border = '1px solid red'
		shake(title)
		return false
	} else {
		title.style.border = '1px solid #bfc9d4'
		if (body.value == "") {
			body.style.border = '1px solid red'
			shake(body)
			return false
		} else {
			body.style.border = '1px solid #bfc9d4'
			if (image.value == "") {
				image.style.border = '1px solid red'
				shake(image)
				return false
			} else {
				image.style.border = '1px solid #bfc9d4'
				return true
			}
		}
	}
}

function editsplashCheck() {
	let title = document.getElementById('title' + id)
	let body = document.getElementById('body' + id)
	let image = document.getElementById('image' + id)

	if (title.value == "") {
		title.style.border = '1px solid red'
		shake(title)
		return false
	} else {
		title.style.border = '1px solid #bfc9d4'
		if (body.value == "") {
			body.style.border = '1px solid red'
			shake(body)
			return false
		} else {
			body.style.border = '1px solid #bfc9d4'
			if (image.value == "") {
				image.style.border = '1px solid red'
				shake(image)
				return false
			} else {
				image.style.border = '1px solid #bfc9d4'
				return true
			}
		}
	}
}

function splashStatus(id) {
	$.ajax({
		type: "POST",
		url: "ajax/splashStatus.php",
		data: { 'id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + id).checked) {
					document.getElementById('status' + id).checked = false
				} else {
					document.getElementById('status' + id).checked = true
				}
			}
		}
	})
}

function bannerStatus(id) {
	$.ajax({
		type: "POST",
		url: "ajax/bannerStatus.php",
		data: { 'id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status) {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + id).checked) {
					document.getElementById('status' + id).checked = false
				} else {
					document.getElementById('status' + id).checked = true
				}
			}
		}
	})
}

function cuisineCheck() {
	let name = document.getElementById('name')
	let image = document.getElementById('image')

	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (image.value == "") {
			image.style.border = '1px solid red'
			shake(image)
			return false
		} else {
			image.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function editcuisineCheck(id) {
	let name = document.getElementById('name' + id)
	let image = document.getElementById('image' + id)

	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (image.value == "") {
			image.style.border = '1px solid red'
			shake(image)
			return false
		} else {
			image.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function checkCuisine(name) {
	$.ajax({
		type: "POST",
		url: "ajax/cuisineCheck.php",
		data: { 'name': name },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('ErrorMes').checked) {
					document.getElementById('ErrorMes').checked = false
				} else {
					document.getElementById('ErrorMes').checked = true
				}
			}
		}
	})
}

function checkTopBrand(val) {
	$.ajax({
		type: "POST",
		url: "ajax/checkTopBrand.php",
		data: { 'brand_name': val },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('ErrorMes').innerHTML = "Brand Name Already Exist"
				document.getElementById('ErrorMes').style.color = "red"
			} else {
				document.getElementById('ErrorMes').innerHTML = "Brand Name Available"
				document.getElementById('ErrorMes').style.color = "green"
			}
		}
	})
}

function editCheckTopBrand(val, id) {
	$.ajax({
		type: "POST",
		url: "ajax/checkTopBrand.php",
		data: { 'brand_name': val, 'brand_id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == true) {
				document.getElementById('ErrorMes' + id).innerHTML = "Brand Name Already Exist"
				document.getElementById('ErrorMes' + id).style.color = "red"
			} else {
				document.getElementById('ErrorMes' + id).innerHTML = "Brand Name Available"
				document.getElementById('ErrorMes' + id).style.color = "green"
			}
		}
	})
}

function PickCategoryValidate(name) {
	$.ajax({
		type: "POST",
		url: "ajax/PickCategoryCheck.php",
		data: { 'name': name },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('ErrorMes').checked) {
					document.getElementById('ErrorMes').checked = false
				} else {
					document.getElementById('ErrorMes').checked = true
				}
			}
		}
	})
}

function PickCategoryCheck() {
	let name = document.getElementById('name')
	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		return true
	}
}

function preorderCheck() {
	let name = document.getElementById('name')
	let city = document.getElementById('city')
	let booking_start_date = document.getElementById('booking_start_date')
	let booking_end_date = document.getElementById('booking_end_date')
	let banner = document.getElementById('banner')
	let service = document.getElementById('service')
	let delivery_start_time = document.getElementById('delivery_start_time')
	let delivery_end_time = document.getElementById('delivery_end_time')

	if (name.value == "") {
		name.style.border = '1px solid red'
		shake(name)
		return false
	} else {
		name.style.border = '1px solid #bfc9d4'
		if (city.value == "") {
			city.style.border = '1px solid red'
			shake(city)
			return false
		} else {
			city.style.border = '1px solid #bfc9d4'
			if (booking_start_date.value == "") {
				booking_start_date.style.border = '1px solid red'
				shake(booking_start_date)
				return false
			} else {
				booking_start_date.style.border = '1px solid #bfc9d4'
				if (booking_end_date.value == "") {
					booking_end_date.style.border = '1px solid red'
					shake(booking_end_date)
					return false
				} else {
					booking_end_date.style.border = '1px solid #bfc9d4'
					if (banner.value == "") {
						banner.style.border = '1px solid red'
						shake(banner)
						return false
					} else {
						banner.style.border = '1px solid #bfc9d4'
						if (service.value == "") {
							service.style.border = '1px solid red'
							shake(service)
							return false
						} else {
							service.style.border = '1px solid #bfc9d4'
							if (delivery_start_time.value == "") {
								delivery_start_time.style.border = '1px solid red'
								shake(delivery_start_time)
								return false
							} else {
								delivery_start_time.style.border = '1px solid #bfc9d4'
								if (delivery_end_time.value == "") {
									delivery_end_time.style.border = '1px solid red'
									shake(delivery_end_time)
									return false
								} else {
									delivery_end_time.style.border = '1px solid #bfc9d4'
									return true
								}
							}
						}
					}
				}
			}
		}
	}
}

function preorderStatus(preorder_id) {
	$.ajax({
		type: "POST",
		url: "ajax/preorderStatus.php",
		data: { 'pre_order_id': preorder_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + preorder_id).checked) {
					document.getElementById('status' + preorder_id).checked = false
				} else {
					document.getElementById('status' + preorder_id).checked = true
				}
			}
		}
	})
}

function preorderproductCheck() {
	let product = document.getElementById('product')
	let discription = document.getElementById('discription')

	if (product.value == "") {
		product.style.border = '1px solid red'
		shake(product)
		return false
	} else {
		product.style.border = '1px solid #bfc9d4'
		if (discription.value == "") {
			discription.style.border = '1px solid red'
			shake(discription)
			return false
		} else {
			discription.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function setDeliveryPartner(delivery_partner_id, order_id) {
	$.ajax({
		type: "POST",
		url: "ajax/AssignDeliverypartner.php",
		data: { 'delivery_partner_id': delivery_partner_id, 'order_id': order_id },
		success: function (data) {
			// console.log(JSON.stringify(data));
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
			}
		}
	})
}

function setDeliveryPartnerBatch(delivery_partner_id, batch_orders_id) {
	$.ajax({
		type: "POST",
		url: "ajax/AssignDeliverypartner.php",
		data: { 'delivery_partner_id': delivery_partner_id, 'batch_orders_id': batch_orders_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
			}
		}
	})
}

function setDeliveryPartnerOtherOrder(delivery_partner_id, other_orders_id) {
	$.ajax({
		type: "POST",
		url: "ajax/AssignDeliverypartner.php",
		data: { 'delivery_partner_id': delivery_partner_id, 'other_orders_id': other_orders_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
			}
		}
	})
}

function deliverypartnerStatus(login_id) {
	$.ajax({
		type: "POST",
		url: "ajax/deliverypartnerStatus.php",
		data: { 'login_id': login_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + login_id).checked) {
					document.getElementById('status' + login_id).checked = false
				} else {
					document.getElementById('status' + login_id).checked = true
				}
			}
		}
	})
}

function deliveryPartnerZoneCloseStatus(login_id) {
	$.ajax({
		type: "POST",
		url: "ajax/deliveryPartnerZoneCloseStatus.php",
		data: { 'login_id': login_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('zone_close' + login_id).checked) {
					document.getElementById('zone_close' + login_id).checked = false
				} else {
					document.getElementById('zone_close' + login_id).checked = true
				}
			}
		}
	})
}

function getDiv(type) {

	let city_id = document.getElementById('city_id').value
	$.ajax({
		type: "POST",
		url: "ajax/getnotificationDiv.php",
		data: { 'type': type, 'city_id': city_id },
		beforeSend: function () {
			$("#extra_div").addClass("loader")

			$.ajax({
				type: "POST",
				url: "ajax/getpromotionShop.php",
				data: { 'promotion_type': 0, 'city_id': 0 },
				beforeSend: function () {
					$("#shop").addClass("loader")

					$.ajax({
						type: "POST",
						url: "ajax/getnotificationCategory.php",
						data: { 'promotion_type': 0, 'shop_id': 0 },
						beforeSend: function () {
							$("#categoryDiv").addClass("loader")
						},
						success: function (data) {
							$("#categoryDiv").html(data)
							$("#categoryDiv").removeClass("loader")
						}
					})
				},
				success: function (data) {
					$("#shop").html(data)
					$("#shop").removeClass("loader")
				}
			})
		},
		success: function (data) {
			$("#extra_div").html(data)
			$("#extra_div").removeClass("loader")
		}
	})
}

function getNotificationShop(promotion_type) {
	let city_id = document.getElementById('city_id').value
	$.ajax({
		type: "POST",
		url: "ajax/getpromotionShop.php",
		data: { 'promotion_type': promotion_type, 'city_id': city_id },
		beforeSend: function () {
			$("#shop").addClass("loader")

			$.ajax({
				type: "POST",
				url: "ajax/getnotificationCategory.php",
				data: { 'promotion_type': 0, 'shop_id': 0 },
				beforeSend: function () {
					$("#categoryDiv").addClass("loader")
				},
				success: function (data) {
					$("#categoryDiv").html(data)
					$("#categoryDiv").removeClass("loader")
				}
			})
		},
		success: function (data) {
			$("#shop").html(data)
			$("#shop").removeClass("loader")
		}
	})
}

function getnotificationCategory(shop_id, promotion_type) {
	$.ajax({
		type: "POST",
		url: "ajax/getnotificationCategory.php",
		data: { 'promotion_type': promotion_type, 'shop_id': shop_id },
		beforeSend: function () {
			$("#categoryDiv").addClass("loader")
		},
		success: function (data) {
			$("#categoryDiv").html(data)
			$("#categoryDiv").removeClass("loader")
		}
	})
}

function getallUser() {
	$.ajax({
		type: "POST",
		url: "ajax/getallUser.php",
		success: function (data) {
			sessionStorage.setItem('users', data)
		}
	})
}

function notificationCheck(e) {
	e.preventDefault()

	let city_id = document.getElementById('city_id')
	let notification_title = document.getElementById('notification_title')
	let notification_image = document.getElementById('notification_image')
	let message = document.getElementById('message')
	let type = document.getElementById('type')
	let image_url = document.getElementById('image_url')
	let promotion_type = document.getElementById('promotion_type')
	let shop_id = document.getElementById('shop_id')
	let coupon_id = document.getElementById('coupon_id')
	let category = document.getElementById('category')
	let combo = document.getElementById('combo')


	if (city_id.value == "") {
		city_id.style.border = '1px solid red'
		shake(city_id)
		return false
	} else {
		city_id.style.border = '1px solid #bfc9d4'
		if (notification_title.value == "") {
			notification_title.style.border = '1px solid red'
			shake(notification_title)
			return false
		} else {
			notification_title.style.border = '1px solid #bfc9d4'
			if (message.value == "") {
				message.style.border = '1px solid red'
				shake(message)
				return false
			} else {
				message.style.border = '1px solid #bfc9d4'
				if (type.value == "") {
					type.style.border = '1px solid red'
					shake(type)
					return false
				} else {
					type.style.border = '1px solid #bfc9d4'
					if (type.value == "App") {
						send()
					} else {
						if (type.value == "URL") {
							if (image_url.value == "") {
								image_url.style.border = '1px solid red'
								shake(image_url)
								return false
							} else {
								image_url.style.border = '1px solid #bfc9d4'
								send()
							}
						} else {
							if (promotion_type.value == "") {
								promotion_type.style.border = '1px solid red'
								shake(promotion_type)
								return false
							} else {
								promotion_type.style.border = '1px solid #bfc9d4'
								if (promotion_type.value == "Coupon") {
									if (coupon_id.value == "") {
										coupon_id.style.border = '1px solid red'
										shake(coupon_id)
										return false
									} else {
										coupon_id.style.border = '1px solid #bfc9d4'
									}
								} else {
									if (shop_id.value == "") {
										shop_id.style.border = '1px solid red'
										shake(shop_id)
										return false
									} else {
										shop_id.style.border = '1px solid #bfc9d4'
										if (promotion_type.value == "Category") {
											if (category.value == "") {
												category.style.border = '1px solid red'
												shake(category)
												return false
											} else {
												category.style.border = '1px solid #bfc9d4'
												send()
											}
										} else {
											if (combo.value == "") {
												combo.style.border = '1px solid red'
												shake(combo)
												return false
											} else {
												combo.style.border = '1px solid #bfc9d4'
												send()
											}
										}
									}
								}
							}
						}
					}
				}
			}
		}
	}
}

function send() {
	let check = false

	if (document.getElementById('addButton')) {
		document.getElementById('addButton').style.display = 'none'
		check = true
	}

	if (check) {
		let city_id = document.getElementById('city_id').value
		let notification_title = document.getElementById('notification_title').value
		let notification_image = document.getElementById('notification_image').value
		let message = document.getElementById('message').value
		let type = document.getElementById('type').value
		let promotion_type = ''

		if (document.getElementById('promotion_type')) {
			promotion_type = document.getElementById('promotion_type').value
		}

		let linkUrl = ""
		let shop_id = ""
		let combo = ""
		let category = ""
		let coupon_id = ""

		let directType = 0

		if (type == "URL") {
			linkUrl = document.getElementById('image_url').value
			directType = 2
		} else {
			if (type == "Promotion") {
				if (promotion_type == "Category") {
					category = document.getElementById('category').value
					shop_id = document.getElementById('shop_id').value
					directType = 3
				} else {
					if (promotion_type == "Coupon") {
						coupon_id = document.getElementById('coupon_id').value
						directType = 5
					} else {
						shop_id = document.getElementById('shop_id').value
						combo = document.getElementById('combo').value
						directType = 4
					}
				}
			}
		}

		let user_list = JSON.parse(sessionStorage.getItem('users')).USERS

		let i = 0
		let fillter_users = Array()
		for (let key in user_list) {
			let current_user = user_list[key]
			if (city_id == current_user.city_id) {
				fillter_users.push(current_user)
			}
			i++
		}

		if (fillter_users.length) {
			$.ajax({
				type: "POST",
				url: "ajax/createNotification.php",
				async: false,
				data: {
					'notification_title': notification_title,
					'notification_image': notification_image,
					'message': message,
					'notification_type': type,
					'promotion_type': promotion_type,
					'shop_id': shop_id,
					'combo': combo,
					'category': category,
					'coupon_id': coupon_id,
					'linkUrl': linkUrl,
					'type': directType,
					'city_id': city_id
				},
				success: function (data) {
					let result = JSON.parse(data)

					if (result.status) {
						let notification_id = result.notification_id

						sendPushUser(notification_id, city_id, fillter_users)
					} else {
						window.location.href = "notification.php?err=Unable to create notification"
					}
				}
			})
		}
	}
}

function sendPushUser(notification_id, city_id, fillter_users) {
	if (!fillter_users) {
		fillter_users = Array()
		let user_list = JSON.parse(sessionStorage.getItem('users')).USERS

		let i = 0
		for (let key in user_list) {
			let current_user = user_list[key]
			if (city_id == current_user.city_id) {
				fillter_users.push(current_user)
			}
			i++
		}
	}

	let successArray = Array()
	let failArray = Array()

	fillter_users.forEach(element => {
		let user_id = element.user_id
		let user_name = element.user_name
		let user_fcm_token = element.user_fcm_token

		$.ajax({
			type: "POST",
			url: "ajax/sendNotification.php",
			async: false,
			data: {
				'user_id': user_id,
				'user_name': user_name,
				'user_fcm_token': user_fcm_token,
				'notification_id': notification_id
			},
			success: function (data) {
				let result = JSON.parse(data)

				if (result.status) {
					successArray.push(user_id)
				} else {
					failArray.push(user_id)
				}
			}
		})
	})

	if (successArray.length) {
		window.location.href = "notification.php?msg=Notification sent"
	} else {
		window.location.href = "notification.php?err=Unable to send notification"
	}
}

function getArea(city_id) {
	$.ajax({
		type: "POST",
		url: "ajax/getArea.php",
		data: { 'city_id': city_id },
		beforeSend: function () {
			$("#area").addClass("loader")
		},
		success: function (data) {
			$("#area").html(data)
			$("#area").removeClass("loader")
			document.getElementById('shops').options.length = 0;
		}
	})
}

// function getAreaShops(area_id) {
// 	$.ajax({
// 		type: "POST",
// 		url: "ajax/getAreaShops1.php",
// 		data: { 'area_id': area_id },
// 		beforeSend: function () {
// 			$("#shops").addClass("loader")
// 		},
// 		success: function (data) {
// 			$("#shops").html(data)
// 			$("#shops").removeClass("loader")
// 		}
// 	})
// }

function getAreaShops() {
	let area = document.getElementById('area').options
	let areaIDArray = []

	for (let i = 0; i < area.length; i++) {
		if (area[i].selected) {
			areaIDArray.push(area[i].value)
		}
	}
	$.ajax({
		type: "POST",
		url: "ajax/getAreaShops.php",
		data: { 'area': areaIDArray },
		success: function (data) {
			let jsonOut = JSON.parse(data)
			document.getElementById('shops').innerHTML = jsonOut.inner
			document.getElementById('shopload').innerHTML = jsonOut.outer
		}
	})
}

function getAreaRiders() {
	let area = document.getElementById('area').options
	let areaIDArray = []

	for (let i = 0; i < area.length; i++) {
		if (area[i].selected) {
			areaIDArray.push(area[i].value)
		}
	}
	$.ajax({
		type: "POST",
		url: "ajax/getAreaRiders.php",
		data: { 'area': areaIDArray },
		success: function (data) {
			let jsonOut = JSON.parse(data)
			document.getElementById('delivery_partner').innerHTML = jsonOut.inner
			document.getElementById('shopload').innerHTML = jsonOut.outer
		}
	})
}

function get(value) {
	$.ajax({
		type: "POST",
		url: "ajax/getReport.php",
		data: { 'value': value },
		beforeSend: function () {
			$("#sales_report").addClass("loader")
		},
		success: function (data) {
			$("#sales_report").html(data)
			$("#sales_report").removeClass("loader")
		}
	})
}

function paymentstatus(id) {
	$.ajax({
		type: "POST",
		url: "ajax/paymentStatus.php",
		data: { 'payment_mode_id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('status' + id).checked) {
					document.getElementById('status' + id).checked = false
				} else {
					document.getElementById('status' + id).checked = true
				}
			}
		}
	})
}

function checkPay() {
	let date = document.getElementById('date')
	let amount = document.getElementById('amount')
	if (date.value == "") {
		date.style.border = '1px solid red'
		shake(date)
		return false
	} else {
		date.style.border = '1px solid #bfc9d4'
		if (amount.value == "") {
			amount.style.border = '1px solid red'
			shake(amount)
			return false
		} else {
			amount.style.border = '1px solid #bfc9d4'
			return true
		}
	}
}

function timerStatus() {
	$.ajax({
		type: "POST",
		url: "ajax/timerStatus.php",
		data: { 'timer_id': 1 },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('recommendedStatus').checked) {
					document.getElementById('recommendedStatus').checked = false
				} else {
					document.getElementById('recommendedStatus').checked = true
				}
			}
		}
	})
}

function scratchStatus(id) {
	$.ajax({
		type: "POST",
		url: "ajax/timerStatus.php",
		data: { 'scratch_id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('scratch_card_status').checked) {
					document.getElementById('scratch_card_status').checked = false
				} else {
					document.getElementById('scratch_card_status').checked = true
				}
			}
		}
	})
}

function redeemOfferStatus(id) {
	$.ajax({
		type: "POST",
		url: "ajax/redeemOfferStatus.php",
		data: { 'redeem_offer_id': id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('redeemOfferStatus').checked) {
					document.getElementById('redeemOfferStatus').checked = false
				} else {
					document.getElementById('redeemOfferStatus').checked = true
				}
			}
		}
	})
}

function shopDeactivateStatus(shop_id) {
	$.ajax({
		type: "POST",
		url: "ajax/shopDeactivateStatus.php",
		data: { 'shop_id': shop_id },
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('deactivate_status' + shop_id).checked) {
					document.getElementById('deactivate_status' + shop_id).checked = false
				} else {
					document.getElementById('deactivate_status' + shop_id).checked = true
				}
			}
		}
	})
}


function adminAccess(element,control,id,accessName) {
	let status = 0
    let msg = accessName + ' revoked'
    if(element.checked){
        status = 1
        msg = accessName + ' assigned'
    }
	$.ajax({
		type: "POST",
		url: "ajax/adminAccess.php",
		data:{'control':control,'id':id,'status':status},
		success: function (data) {
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: msg,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('adminAccess' + id).checked) {
					document.getElementById('adminAccess' + id).checked = false
				} else {
					document.getElementById('adminAccess' + id).checked = true
				}
			}
		}
	})
}

function adminAccessLoginBased(element,control,loginId,id,accessName) {
	let status = 0
    let msg = accessName + ' revoked'
    if(element.checked){
        status = 1
        msg = accessName + ' assigned'
    }
	$.ajax({
		type: "POST",
		url: "ajax/adminAccessLoginBased.php",
		data:{'loginId':loginId,'control':control,'id':id,'status':status},
		success: function (data) {
			console.log(data);
			let responce = JSON.parse(data)
			if (responce.status == 'success') {
				Snackbar.show({
					text: msg,
					pos: 'bottom-right',
					actionText: 'Success',
					actionTextColor: '#A1D433',
					duration: 5000
				})
				return true
			} else {
				Snackbar.show({
					text: responce.message,
					pos: 'bottom-right',
					actionText: 'Error',
					actionTextColor: '#8dbf42',
					duration: 5000
				})
				if (document.getElementById('adminAccessLoginBased' + id).checked) {
					document.getElementById('adminAccessLoginBased' + id).checked = false
				} else {
					document.getElementById('adminAccessLoginBased' + id).checked = true
				}
			}
		}
	})
}