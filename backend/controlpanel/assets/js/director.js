const directorOrder = () => {
  const orderContentElement = document.getElementById('orderContents')

  if (orderContentElement.innerHTML) {
    const content = JSON.parse(orderContentElement.innerHTML)

    if (content.status) {
      zoneOrdersChart(content.orders)
    }
    dailyOrdersChart(content.singleFilterAreaList, content.singleAreaCounter)
    monthlyOrdersChart(content.areaListMonthFilter)
  }
}

const zoneOrdersChart = (orders) => {
  const areaList = Array()
  const areaBasedOrders = Array()

  orders.map((order) => {
    const areaName = order.areaName

    const areaBasedCount = areaBasedOrders[areaName] ?? 0

    areaBasedOrders[areaName] = areaBasedCount + 1

    if (!areaList.includes(areaName))
      areaList.push(areaName)
  })

  const areaBasedOrdersArray = Array()

  areaList.map(areaName => {
    const areaBasedOrdersCount = areaBasedOrders[areaName] ?? 0

    areaBasedOrdersArray.push(areaBasedOrdersCount)
  })

  const chart = {
    chart: {
      height: 400,
      type: 'bar',
      toolbar: {
        show: false,
      },
      width: '100%'
    },
    colors: ['#4F81BC'],
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: areaList.length == 1 ? '15%' : '35%'
      },
    },
    dataLabels: {
      enabled: false
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
        offsetX: -5,
        offsetY: 0
      },
      itemMargin: {
        horizontal: 10,
        vertical: 8
      }
    },
    grid: {
      borderColor: '#4F81BC',
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [{
      name: 'Orders',
      data: areaBasedOrdersArray
    }],
    xaxis: {
      categories: areaList,
    },
    fill: {
      type: 'gradient',
      gradient: {
        shade: 'dark',
        type: 'vertical',
        shadeIntensity: 0.3,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 0.8,
        stops: [0, 100]
      }
    },
    tooltip: {
      marker: {
        show: false,
      },
      theme: 'dark',
      y: {
        formatter: function (val) {
          return val
        }
      }
    },
    responsive: [
      {
        breakpoint: 767,
        options: {
          plotOptions: {
            bar: {
              borderRadius: 0,
              columnWidth: "50%"
            }
          }
        }
      },
    ]
  }

  const newChart = new ApexCharts(
    document.querySelector("#zoneWiseOrders"),
    chart
  )

  newChart.render()
}

const dailyOrdersChart = (areaList, areaBasedCount) => {
  if(areaList.length){
    const yesterdayArray = Array()
    const todayArray = Array()
  
    areaList.map(areaName => {
      const currentAreaCount = areaBasedCount[areaName]
  
      const today = currentAreaCount.today ?? 0
      const yesterday = currentAreaCount.yesterday ?? 0
  
      todayArray.push(today)
      yesterdayArray.push(yesterday)
    })
  
    const chart = {
      chart: {
        height: 400,
        type: 'bar',
        toolbar: {
          show: false,
        },
        width: '100%'
      },
      colors: ['#4F81BC', '#C0504E'],
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: areaList.length == 1 ? '15%' : '35%'
        },
      },
      dataLabels: {
        enabled: false
      },
      legend: {
        position: 'bottom',
        horizontalAlign: 'center',
        fontSize: '14px',
        markers: {
          width: 10,
          height: 10,
          offsetX: -5,
          offsetY: 0
        },
        itemMargin: {
          horizontal: 10,
          vertical: 8
        }
      },
      grid: {
        borderColor: '#e0e6ed',
      },
      stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
      },
      series: [{
        name: 'Yesterday',
        data: yesterdayArray
      },{
        name: 'Today',
        data: todayArray
      }],
      xaxis: {
        categories: areaList,
      },
      fill: {
        type: 'gradient',
        gradient: {
          shade: 'dark',
          type: 'vertical',
          shadeIntensity: 0.3,
          inverseColors: false,
          opacityFrom: 1,
          opacityTo: 0.8,
          stops: [0, 100]
        }
      },
      tooltip: {
        marker: {
          show: false,
        },
        theme: 'dark',
        y: {
          formatter: function (val) {
            return val
          }
        }
      },
      responsive: [
        {
          breakpoint: 767,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 0,
                columnWidth: "50%"
              }
            }
          }
        },
      ]
    }
  
    const newChart = new ApexCharts(
      document.querySelector("#dayWiseOrders"),
      chart
    )
  
    newChart.render()
  }
}

const monthlyOrdersChart = (areaOrdersMonthWise) => {
  const areaList = Array()
  const thisMonthArray = Array()
  const lastMonthArray = Array()

  for (const areaName in areaOrdersMonthWise) {
    if (Object.hasOwnProperty.call(areaOrdersMonthWise, areaName)) {
      const areaBasedCount = areaOrdersMonthWise[areaName];
      
      if(!areaList.includes(areaName)){
        areaList.push(areaName)
      }

      const thisMonth = areaBasedCount.thisMonth ?? 0
      const lastMonth = areaBasedCount.lastMonth ?? 0

      thisMonthArray.push(thisMonth)
      lastMonthArray.push(lastMonth)
    }
  }

  const chart = {
    chart: {
      height: 400,
      type: 'bar',
      toolbar: {
        show: false,
      },
      width: '100%'
    },
    colors: ['#4F81BC', '#C0504E'],
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: areaList.length == 1 ? '15%' : '35%'
      },
    },
    dataLabels: {
      enabled: false
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
        offsetX: -5,
        offsetY: 0
      },
      itemMargin: {
        horizontal: 10,
        vertical: 8
      }
    },
    grid: {
      borderColor: '#e0e6ed',
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [{
      name: 'Last Month',
      data: lastMonthArray
    },{
      name: 'This Month',
      data: thisMonthArray
    }],
    xaxis: {
      categories: areaList,
    },
    fill: {
      type: 'gradient',
      gradient: {
        shade: 'dark',
        type: 'vertical',
        shadeIntensity: 0.3,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 0.8,
        stops: [0, 100]
      }
    },
    tooltip: {
      marker: {
        show: false,
      },
      theme: 'dark',
      y: {
        formatter: function (val) {
          return val
        }
      }
    },
    responsive: [
      {
        breakpoint: 767,
        options: {
          plotOptions: {
            bar: {
              borderRadius: 0,
              columnWidth: "50%"
            }
          }
        }
      },
    ]
  }

  const newChart = new ApexCharts(
    document.querySelector("#monthWiseOrders"),
    chart
  )

  newChart.render()
}

const directorRider = () => {
  const riderContentElement = document.getElementById('riderContents')

  if (riderContentElement.innerHTML) {
    const content = JSON.parse(riderContentElement.innerHTML)

    if (content.status) {
      counterRider()
      // riderMap(content.deliveryPartner)
      zoneRiders(content.deliveryPartner)
    }
  }
}

const counterRider = () => {
  const counterElement = document.getElementsByClassName('counterElement')

  if (counterElement.length) {
    for (const individualElement of counterElement) {
      const counterValue = parseInt(individualElement.innerHTML)

      let i = 0
      const interval = setInterval(() => {
        individualElement.innerHTML = i
        i++

        if (i > counterValue)
          clearInterval(interval)
      }, 100);
    }
  }
}

const riderMap = (riders) => {
  if (riders.length) {
    const greenIcon = L.icon({
      iconUrl: 'Images/green.png',
      iconSize: [45, 45],
      iconAnchor: [22, 94],
      popupAnchor: [-3, -76],
      shadowSize: [68, 95],
      shadowAnchor: [22, 94]
    })

    const redIcon = L.icon({
      iconUrl: 'Images/red.png',
      iconSize: [45, 45],
      iconAnchor: [22, 94],
      popupAnchor: [-3, -76],
      shadowSize: [68, 95],
      shadowAnchor: [22, 94]
    })

    const map = L.map('basic-map').setView([riders[0].latitude, riders[0].longitude], 10)

    L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
      maxZoom: 30,
      attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, ' +
        'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
      id: 'mapbox/streets-v11',
      tileSize: 512,
      zoomOffset: -1
    }).addTo(map);

    riders.forEach(rider => {
      L.marker([
        rider.latitude,
        rider.longitude
      ], {
        icon: rider.availability ? greenIcon : redIcon
      })
        .addTo(map)
        .bindPopup(`<b>${rider.name}</b>`)
    });
  }
}

const zoneRiders = (riders) => {
  const areaList = Array()
  const areaBasedRiders = Array()

  riders.map((rider) => {
    const areaName = rider.area_name

    const areaBasedRidersCount = areaBasedRiders[areaName] ?? {
      active: 0,
      inactive: 0
    }

    if (rider.availability) {
      areaBasedRidersCount.active += 1
    } else {
      areaBasedRidersCount.inactive += 1
    }

    areaBasedRiders[areaName] = areaBasedRidersCount

    if (!areaList.includes(areaName))
      areaList.push(areaName)
  })

  const activeRider = Array()
  const inactiveRider = Array()

  areaList.map(areaName => {
    const areaBasedRidersCount = areaBasedRiders[areaName] ?? {
      active: 0,
      inactive: 0
    }

    activeRider.push(areaBasedRidersCount.active)
    inactiveRider.push(areaBasedRidersCount.inactive)
  })

  const chart = {
    chart: {
      height: areaList.length == 1 ? 400 : areaList.length * 80,
      type: 'bar',
      toolbar: {
        show: false,
      },
      width: '85%'
    },
    colors: ['#4F81BC', '#C0504E'],
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: areaList.length == 1 ? '15%' : '35%'
      },
    },
    dataLabels: {
      enabled: false
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
        offsetX: -5,
        offsetY: 0
      },
      itemMargin: {
        horizontal: 10,
        vertical: 8
      }
    },
    grid: {
      borderColor: '#e0e6ed',
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [{
      name: 'Available',
      data: activeRider
    }, {
      name: 'Unavailable',
      data: inactiveRider
    }],
    xaxis: {
      categories: areaList,
    },
    fill: {
      type: 'gradient',
      gradient: {
        shade: 'dark',
        type: 'vertical',
        shadeIntensity: 0.3,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 0.8,
        stops: [0, 100]
      }
    },
    tooltip: {
      marker: {
        show: false,
      },
      theme: 'dark',
      y: {
        formatter: function (val) {
          return val
        }
      }
    },
    responsive: [
      {
        breakpoint: 767,
        options: {
          plotOptions: {
            bar: {
              borderRadius: 0,
              columnWidth: "50%"
            }
          }
        }
      },
    ]
  }

  const newChart = new ApexCharts(
    document.querySelector("#zoneWiseRiders"),
    chart
  )

  newChart.render()
}

const areaFilter = (value, url) => {
  if (value) {
    window.location.href = `${url}?zone=${value}`
  }
}

const areaFilterWithDate = (url) => {
  const zone = document.getElementById('zone').value
  const date = document.getElementById('date').value

  if (zone) {
    window.location.href = `${url}?zone=${zone}&date=${date}`
  } else {
    window.location.href = `${url}?date=${date}`
  }
}

const directorShop = () => {
  const shopContentsElement = document.getElementById('shopContents')

  if (shopContentsElement.innerHTML) {
    const content = JSON.parse(shopContentsElement.innerHTML)

    zoneShopChart(content.areaList,content.allShopArray,content.availableShopArray)
  }
}

const zoneShopChart = (areaList, allShopList, availableShopList) => {
  const chart = {
    chart: {
      height: areaList.length == 1 ? 400 : areaList.length * 50,
      type: 'bar',
      toolbar: {
        show: false,
      },
      width: '85%'
    },
    colors: ['#9595B4', '#3C3632'],
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: areaList.length == 1 ? '15%' : '35%'
      },
    },
    dataLabels: {
      enabled: false
    },
    legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontSize: '14px',
      markers: {
        width: 10,
        height: 10,
        offsetX: -5,
        offsetY: 0
      },
      itemMargin: {
        horizontal: 10,
        vertical: 8
      }
    },
    grid: {
      borderColor: '#e0e6ed',
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [{
      name: 'Total Shops',
      data: allShopList
    },{
      name: 'Available Shops',
      data: availableShopList
    }],
    xaxis: {
      categories: areaList,
    },
    fill: {
      type: 'gradient',
      gradient: {
        shade: 'dark',
        type: 'vertical',
        shadeIntensity: 0.3,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 0.8,
        stops: [0, 100]
      }
    },
    tooltip: {
      marker: {
        show: false,
      },
      theme: 'dark',
      y: {
        formatter: function (val) {
          return val
        }
      }
    },
    responsive: [
      {
        breakpoint: 767,
        options: {
          plotOptions: {
            bar: {
              borderRadius: 0,
              columnWidth: "50%"
            }
          }
        }
      },
    ]
  }

  const newChart = new ApexCharts(
    document.querySelector("#zoneWiseShops"),
    chart
  )

  newChart.render()
}