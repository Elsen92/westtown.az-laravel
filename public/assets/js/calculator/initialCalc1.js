const _initialRoomSelectField = document.getElementById("room");
const _initialAreaSelectField = document.getElementById("area");
const _initialMonthSelectField = document.getElementById("month");
const _initialPercentSelectField = document.getElementById("percent");
const _initialpaymentByMonthSelectField = document.getElementById("paymentByMonth");

const _initialApartmentsPrice =  [
    {
        id: 1,
        name: "1 Otaqlı",
        areas: [
            {
                id: 1,
                area: 51.27,
                room: 1,
                areaName: "51.27 m&sup2;",
            },
            {
                id: 2,
                area: 58.46,
                room: 1,
                areaName: "58.46 m&sup2;",
            },
            {
                id: 3,
                area: 59.94,
                room: 1,
                areaName: "59.94 m&sup2;",
            },
            {
                id: 4,
                area: 60.49,
                room: 1,
                areaName: "60.49 m&sup2;",
            },
            {
                id: 5,
                area: 64.78,
                room: 1,
                areaName: "64.78 m&sup2;",
            },
        ],
        months: [
            //  {
            //     id: 1,
            //     month: 3,
            //     monthName: "3 Ay",
            // },
             {
                id: 2,
                month: 6,
                monthName: "6 Ay",
            },
            {
                id: 3,
                month: 12,
                monthName: "12 Ay",
            },
            {
                id: 4,
                month: 18,
                monthName: "18 Ay",
            },
            {
                id: 5,
                month: 24,
                monthName: "24 Ay",
            },
        ],
        percents: [
            {
                id: 1,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 2,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 3,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 4,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 5,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 6,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
            {
                percent: 1,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1800 Azn",
                    //     price: 1800,
                    // },
                    {
                        month: 2,
                        priceName: "2085 Azn",
                        price: 2085,
                    },
                    {
                        month: 3,
                        priceName: "2100 Azn",
                        price: 2100,
                    },
                    {
                        month: 4,
                        priceName: "2125 Azn",
                        price: 2125,
                    },
                  
                    {
                        month: 5,
                        priceName: "2150 Azn",
                        price: 2150,
                    },
                ],
            },
            {
                percent: 2,
                months: [
                    //   {
                    //     month: 1,
                    //     priceName: "1800 Azn",
                    //     price: 1800,
                    // },
                    {
                        month: 2,
                        priceName: "2075 Azn",
                        price: 2075,
                    },
                    {
                        month: 3,
                        priceName: "2090 Azn",
                        price: 2090,
                    },
                    {
                        month: 4,
                        priceName: "2115 Azn",
                        price: 2115,
                    },
                    {
                        month: 5,
                        priceName: "2140 Azn",
                        price: 2140,
                    },
                ],
            },
            {
                percent: 3,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1800 Azn",
                    //     price: 1800,
                    // },
                    {
                        month: 2,
                        priceName: "2065 Azn",
                        price: 2065,
                    },
                    {
                        month: 3,
                        priceName: "2080 Azn",
                        price: 2080,
                    },
                    {
                        month: 4,
                        priceName: "2105 Azn",
                        price: 2105,
                    },
                    {
                        month: 5,
                        priceName: "2130 Azn",
                        price: 2130,
                    },
                ],
            },
            {
                percent: 4,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1800 Azn",
                    //     price: 1800,
                    // },
                    {
                        month: 2,
                        priceName: "2060 Azn",
                        price: 2060,
                    },
                    {
                        month: 3,
                        priceName: "2070 Azn",
                        price: 2070,
                    },
                    {
                        month: 4,
                        priceName: "2095 Azn",
                        price: 2095,
                    },
                    {
                        month: 5,
                        priceName: "2120 Azn",
                        price: 2120,
                    },
                ],
            },
            {
                percent: 5,
                months: [
                    //  {
                    //     month: 1,
                    //     priceName: "1800 Azn",
                    //     price: 1800,
                    // },
                    {
                        month: 2,
                        priceName: "2055 Azn",
                        price: 2055,
                    },
                    {
                        month: 3,
                        priceName: "2060 Azn",
                        price: 2060,
                    },
                    {
                        month: 4,
                        priceName: "2085 Azn",
                        price: 2085,
                    },
                    {
                        month: 5,
                        priceName: "2110 Azn",
                        price: 2110,
                    },
                ],
            },
            {
                percent: 6,
                months: [
                    //  {
                    //     month: 1,
                    //     priceName: "1800 Azn",
                    //     price: 1800,
                    // },
                    {
                        month: 2,
                        priceName: "2050 Azn",
                        price: 2050,
                    },
                    {
                        month: 3,
                        priceName: "2050 Azn",
                        price: 2050,
                    },
                    {
                        month: 4,
                        priceName: "2050 Azn",
                        price: 2050,
                    },
                    {
                        month: 5,
                        priceName: "2050 Azn",
                        price: 2050,
                    },
                ],
            },
        ],
    },
    {
        id: 2,
        name: "2 Otaqlı",
        areas: [
            // {
            //     id: 1,
            //     area: 79.08,
            //     room: 2,
            //     areaName: "79.08 m&sup2;",
            // },
            {
                id: 1,
                area: 79.37,
                room: 2,
                areaName: "79.37 m&sup2;",
            },
            {
                id: 2,
                area: 79.56,
                room: 2,
                areaName: "79.56 m&sup2;",
            },
            {
                id: 3,
                area: 85.65,
                room: 2,
                areaName: "85.65 m&sup2;",
            },
        ],
        months: [
            //  {
            //     id: 1,
            //     month: 3,
            //     monthName: "3 Ay",
            // },
             {
                id: 2,
                month: 6,
                monthName: "6 Ay",
            },
            {
                id: 3,
                month: 12,
                monthName: "12 Ay",
            },
            {
                id: 4,
                month: 18,
                monthName: "18 Ay",
            },
            {
                id: 5,
                month: 24,
                monthName: "24 Ay",
            },
            {
                id: 6,
                month: 30,
                monthName: "30 Ay",
            },
            {
                id: 7,
                month: 36,
                monthName: "36 Ay",
            },
        ],
        percents: [
            {
                id: 1,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 2,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 3,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 4,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 5,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 6,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
            {
                percent: 1,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2040 Azn",
                        price: 2040,
                    },
                    {
                        month: 3,
                        priceName: "2050 Azn",
                        price: 2050,
                    },
                    {
                        month: 4,
                        priceName: "2075 Azn",
                        price: 2075,
                    },
                    {
                        month: 5,
                        priceName: "2100 Azn",
                        price: 2100,
                    },
                    {
                        month: 6,
                        priceName: "2125 Azn",
                        price: 2125,
                    },
                    {
                        month: 7,
                        priceName: "2150 Azn",
                        price: 2150,
                    },
                ],
            },
            {
                percent: 2,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2030 Azn",
                        price: 2030,
                    },
                    {
                        month: 3,
                        priceName: "2040 Azn",
                        price: 2040,
                    },
                    {
                        month: 4,
                        priceName: "2065 Azn",
                        price: 2065,
                    },
                    {
                        month: 5,
                        priceName: "2090 Azn",
                        price: 2090,
                    },
                    {
                        month: 6,
                        priceName: "2115 Azn",
                        price: 2115,
                    },
                    {
                        month: 7,
                        priceName: "2140 Azn",
                        price: 2140,
                    },
                ],
            },
            {
                percent: 3,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2020 Azn",
                        price: 2020,
                    },
                    {
                        month: 3,
                        priceName: "2030 Azn",
                        price: 2030,
                    },
                    {
                        month: 4,
                        priceName: "2055 Azn",
                        price: 2055,
                    },
                    {
                        month: 5,
                        priceName: "2080 Azn",
                        price: 2080,
                    },
                    {
                        month: 6,
                        priceName: "2105 Azn",
                        price: 2105,
                    },
                    {
                        month: 7,
                        priceName: "2130 Azn",
                        price: 2130,
                    },
                ],
            },
            {
                percent: 4,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2010 Azn",
                        price: 2010,
                    },
                    {
                        month: 3,
                        priceName: "2020 Azn",
                        price: 2020,
                    },
                    {
                        month: 4,
                        priceName: "2045 Azn",
                        price: 2045,
                    },
                    {
                        month: 5,
                        priceName: "2070 Azn",
                        price: 2070,
                    },
                    {
                        month: 6,
                        priceName: "2095 Azn",
                        price: 2095,
                    },
                    {
                        month: 7,
                        priceName: "2120 Azn",
                        price: 2120,
                    },
                ],
            },
            {
                percent: 5,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2005 Azn",
                        price: 2005,
                    },
                    {
                        month: 3,
                        priceName: "2010 Azn",
                        price: 2010,
                    },
                    {
                        month: 4,
                        priceName: "2035 Azn",
                        price: 2035,
                    },
                    {
                        month: 5,
                        priceName: "2060 Azn",
                        price: 2060,
                    },
                    {
                        month: 6,
                        priceName: "2085 Azn",
                        price: 2085,
                    },
                    {
                        month: 7,
                        priceName: "2110 Azn",
                        price: 2110,
                    },
                ],
            },
            {
                percent: 6,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 3,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 4,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 5,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 6,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 7,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                ],
            }
        ],
    },
    {
        id: 3,
        name: "3 Otaqlı",
        areas: [
            {
                id: 1,
                area: 107.34,
                room: 3,
                areaName: "107.34 m&sup2;",
            },
            {
                id: 2,
                area: 110.94,
                room: 3,
                areaName: "110.94 m&sup2;",
            },
            // {
            //     id: 3,
            //     area: 136.05,
            //     room: 3,
            //     areaName: "136.05 m&sup2;",
            // },
        ],
        months: [
            //  {
            //     id: 1,
            //     month: 3,
            //     monthName: "3 Ay",
            // },
             {
                id: 2,
                month: 6,
                monthName: "6 Ay",
            },
            {
                id: 3,
                month: 12,
                monthName: "12 Ay",
            },
            {
                id: 4,
                month: 18,
                monthName: "18 Ay",
            },
            {
                id: 5,
                month: 24,
                monthName: "24 Ay",
            },
            {
                id: 6,
                month: 30,
                monthName: "30 Ay",
            },
            {
                id: 7,
                month: 36,
                monthName: "36 Ay",
            },
        ],
        percents: [
            {
                id: 1,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 2,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 3,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 4,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 5,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 6,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
            {
                percent: 1,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2040 Azn",
                        price: 2040,
                    },
                    {
                        month: 3,
                        priceName: "2050 Azn",
                        price: 2050,
                    },
                    {
                        month: 4,
                        priceName: "2075 Azn",
                        price: 2075,
                    },
                    {
                        month: 5,
                        priceName: "2100 Azn",
                        price: 2100,
                    },
                    {
                        month: 6,
                        priceName: "2125 Azn",
                        price: 2125,
                    },
                    {
                        month: 7,
                        priceName: "2150 Azn",
                        price: 2150,
                    },
                ],
            },
            {
                percent: 2,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2030 Azn",
                        price: 2030,
                    },
                    {
                        month: 3,
                        priceName: "2040 Azn",
                        price: 2040,
                    },
                    {
                        month: 4,
                        priceName: "2065 Azn",
                        price: 2065,
                    },
                    {
                        month: 5,
                        priceName: "2090 Azn",
                        price: 2090,
                    },
                    {
                        month: 6,
                        priceName: "2115 Azn",
                        price: 2115,
                    },
                    {
                        month: 7,
                        priceName: "2140 Azn",
                        price: 2140,
                    },
                ],
            },
            {
                percent: 3,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2020 Azn",
                        price: 2020,
                    },
                    {
                        month: 3,
                        priceName: "2030 Azn",
                        price: 2030,
                    },
                    {
                        month: 4,
                        priceName: "2055 Azn",
                        price: 2055,
                    },
                    {
                        month: 5,
                        priceName: "2080 Azn",
                        price: 2080,
                    },
                    {
                        month: 6,
                        priceName: "2105 Azn",
                        price: 2105,
                    },
                    {
                        month: 7,
                        priceName: "2130 Azn",
                        price: 2130,
                    },
                ],
            },
            {
                percent: 4,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2010 Azn",
                        price: 2010,
                    },
                    {
                        month: 3,
                        priceName: "2020 Azn",
                        price: 2020,
                    },
                    {
                        month: 4,
                        priceName: "2045 Azn",
                        price: 2045,
                    },
                    {
                        month: 5,
                        priceName: "2070 Azn",
                        price: 2070,
                    },
                    {
                        month: 6,
                        priceName: "2095 Azn",
                        price: 2095,
                    },
                    {
                        month: 7,
                        priceName: "2120 Azn",
                        price: 2120,
                    },
                ],
            },
            {
                percent: 5,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2005 Azn",
                        price: 2005,
                    },
                    {
                        month: 3,
                        priceName: "2010 Azn",
                        price: 2010,
                    },
                    {
                        month: 4,
                        priceName: "2035 Azn",
                        price: 2035,
                    },
                    {
                        month: 5,
                        priceName: "2060 Azn",
                        price: 2060,
                    },
                    {
                        month: 6,
                        priceName: "2085 Azn",
                        price: 2085,
                    },
                    {
                        month: 7,
                        priceName: "2110 Azn",
                        price: 2110,
                    },
                ],
            },
            {
                percent: 6,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1750 Azn",
                    //     price: 1750,
                    // },
                    {
                        month: 2,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 3,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 4,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 5,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 6,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                    {
                        month: 7,
                        priceName: "2000 Azn",
                        price: 2000,
                    },
                ],
            }
        ],
    },
];
function formatNumber (num) {
    return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,")
}
function initialRoom() {
    let innerRoomOption = ``;
    _initialApartmentsPrice.forEach((room) =>(innerRoomOption += `<option  value="${room.id}"  ${room.id == 1 ? "selected" : null}>${room.name}</option>`));
    _initialRoomSelectField.innerHTML = innerRoomOption;
}
function initialArea() {
    let innerAraeOption = ``;
    _initialApartmentsPrice[0].areas.forEach(
        (room) =>
            (innerAraeOption += `<option data-area="${room.area}"  ${
                room.id == 1 ? "selected" : "null"
            } value="${room.id}">${room.areaName}</option>`)
    );
    _initialAreaSelectField.innerHTML = innerAraeOption;
}
function initialMonth() {
    let monthAreaOption = ``;
    _initialApartmentsPrice[0].months.forEach( (month) =>(monthAreaOption += `<option data-area="${month.month}"  ${ month.id == 1 ? `selected` : null} value="${month.id}">${month.monthName}</option>`)
    );
    _initialMonthSelectField.innerHTML = monthAreaOption;
}
function initialPercent(){
    let percentAreaOption = ``;
    _initialApartmentsPrice[0].percents.forEach( (percent) =>(percentAreaOption += `<option data-area="${percent.percent}"  ${percent.id == 1 ? `selected` : null} value="${percent.id}">${percent.percentName}</option>`));
    _initialPercentSelectField.innerHTML = percentAreaOption;
}
function initialPrice(){
    let homePrice=  document.getElementById("homePrice");
    homePrice.innerText = _initialApartmentsPrice[0].areas[0].price;
}
function initialPayment(){
    let initialPayment = document.getElementById("initialPaymet");
    initialPayment.innerText = (_initialApartmentsPrice[0].areas[0].price *_initialApartmentsPrice[0].percents[0].percent) /100;
}
function initialPeriod(){
    let initalPeriod = document.getElementById("monthPeriod");
    initalPeriod.innerText =_initialApartmentsPrice[0].months[0].monthName;
}
function initialpaymentByMonth(){
    let initialpaymentByMonth = document.getElementById("paymentByMonth");
    initialpaymentByMonth.innerHTML = 0
}
function initialHomePrice(){
    let initialHomePrice = document.getElementById("homePrice");
    initialHomePrice.innerHTML = (_initialApartmentsPrice[0].months[0].month * _initialApartmentsPrice[0].prices[0].months[0].price) + (_initialApartmentsPrice[0].areas[0].price *_initialApartmentsPrice[0].percents[0].percent) /100
}
function initialCalculate(){
    initialRoom()
    initialArea()
    initialMonth()
    initialPercent()
    initialPrice()
    initialPayment()
    initialPeriod()
    initialpaymentByMonth()
    initialHomePrice()



}
function calculate(){
    $_room = $("#room").val();
    $_area = $("#area").val();
    $_percent = $("#percent").val();
    $_month = $("#month").val();
    let selectedRoom = _initialApartmentsPrice.filter((room) => room.id === parseInt($_room))[0];
    let selectArea = selectedRoom.areas.filter((area) => area.id === parseInt($_area))[0];
    let selectedMonth = selectedRoom.months.filter((month) => month.id === parseInt($_month))[0];
    let selectedPercent = selectedRoom.percents.filter((percent) => percent.id === parseInt($_percent))[0].percent;
    document.getElementById("monthPeriod").innerHTML = selectedMonth.monthName;
    _initialApartmentsPrice.filter(function (room) {
        if (room.id === parseInt($_room)) {
            room.prices.filter(function (price) {
                if (price.percent === parseInt($_percent)) {
                    price.months.filter(function (month) {
                        if (month.month === parseInt($_month)) {
                            let homePrice = document.getElementById("homePrice");
                            let paymentByMonth =document.getElementById("paymentByMonth");
                            let initialPayment =document.getElementById("initialPaymet");
                            if (selectedPercent === 100) {
                                homePrice.innerHTML = formatNumber((month.price * selectArea.area).toFixed(2))
                                initialPayment.innerHTML = 0 ;
                                paymentByMonth.innerHTML =0
                            } else {
                                let $_homeFixPrice = (month.price * selectArea.area).toFixed(2);
                                let $_initialPrice =  (($_homeFixPrice*selectedPercent)/100).toFixed(2);
                                homePrice.innerHTML = (month.price * selectArea.area).toFixed(2)
                                initialPayment.innerHTML =formatNumber($_initialPrice) ;
                                paymentByMonth.innerHTML = formatNumber((($_homeFixPrice - $_initialPrice)/ selectedMonth.month).toFixed(2));
                            }
                        }
                    });
                }
            });
        }
    });
}
initialCalculate()
calculate()
