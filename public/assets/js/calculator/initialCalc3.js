const _initialBinaSelectField = document.getElementById("bina");
const _initialRoomSelectField = document.getElementById("room");
const _initialAreaSelectField = document.getElementById("area");
const _initialMonthSelectField = document.getElementById("month");
const _initialPercentSelectField = document.getElementById("percent");
const _initialpaymentByMonthSelectField = document.getElementById("paymentByMonth");



const _initialApartmentsPrice =[
    {
        id: 1,
        name: "1 Otaqlı",
        areas: [
            {
                id: 1,
                area: 41.11,
                room: 1,
                areaName: "41.11 m&sup2;",
            },
            {
                id: 2,
                area: 43.39,
                room: 1,
                areaName: "43.39 m&sup2;",
            },
            {
                id: 3,
                area: 43.58,
                room: 1,
                areaName: "43.58 m&sup2;",
            },
            {
                id: 4,
                area: 43.60,
                room: 1,
                areaName: "43.60 m&sup2;",
            },
            {
                id: 5,
                area: 43.75,
                room: 1,
                areaName: "43.75 m&sup2;",
            },
             {
                id: 6,
                area: 46.25,
                room: 1,
                areaName: "46.25 m&sup2;",
            },
             {
                id: 7,
                area: 46.31,
                room: 1,
                areaName: "46.31 m&sup2;",
            },
            {
                id: 8,
                area: 47.15,
                room: 1,
                areaName: "47.15 m&sup2;",
            },
            {
                id: 9,
                area: 47.20,
                room: 1,
                areaName: "47.20 m&sup2;",
            },
            
            {
                id: 10,
                area: 48.31,
                room: 1,
                areaName: "48.31 m&sup2;",
            },
             {
                id: 11,
                area: 48.39,
                room: 1,
                areaName: "48.39 m&sup2;",
            },
             {
                id: 12,
                area: 48.81,
                room: 1,
                areaName: "48.81 m&sup2;",
            },
            {
                id: 13,
                area: 55.89,
                room: 1,
                areaName: "55.89 m&sup2;",
            },
            {
                id: 14,
                area: 57.88,
                room: 1,
                areaName: "57.88 m&sup2;",
            },
            {
                id: 15,
                area: 58.56,
                room: 1,
                areaName: "58.56 m&sup2;",
            },
        ],
        months: [
            // {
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
            }
         
        ],
        percents: [
            // {
            //     id: 1,
            //     percent: 20,
            //     percentName: "20%",
            // },
            {
                id: 2,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 3,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 4,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 5,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 6,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 7,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
            // {
            //     percent: 1,
            //     months: [
            //         {
            //             month: 1,
            //             priceName: "1200 Azn",
            //             price: 1200,
            //         },
            //         {
            //             month: 2,
            //             priceName: "1240 Azn",
            //             price: 1240,
            //         },
            //         {
            //             month: 3,
            //             priceName: "1250 Azn",
            //             price: 1250,
            //         },
            //          {
            //             month: 4,
            //             priceName: "1275 Azn",
            //             price: 1275,
            //         },
            //         {
            //             month: 5,
            //             priceName: "1300 Azn",
            //             price: 1300,
            //         },
            //         {
            //             month: 6,
            //             priceName: "1325 Azn",
            //             price: 1325,
            //         },
            //          {
            //             month: 7,
            //             priceName: "1350 Azn",
            //             price: 1350,
            //         }
                    
            //     ],
            // },
            {
                percent: 2,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                    {
                        month: 3,
                        priceName: "1450 Azn",
                        price: 1450,
                    },
                     {
                        month: 4,
                        priceName: "1475 Azn",
                        price: 1475,
                    },
                    {
                        month: 5,
                        priceName: "1500 Azn",
                        price: 1500,
                    },
                    {
                        month: 6,
                        priceName: "1525 Azn",
                        price: 1525,
                    },
                     {
                        month: 7,
                        priceName: "1550 Azn",
                        price: 1550,
                    }
                    
                ],
            },
            {
                percent: 3,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                    {
                        month: 3,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                     {
                        month: 4,
                        priceName: "1465 Azn",
                        price: 1465,
                    },
                    {
                        month: 5,
                        priceName: "1490 Azn",
                        price: 1490,
                    },
                    {
                        month: 6,
                        priceName: "1515 Azn",
                        price: 1515,
                    },
                     {
                        month: 7,
                        priceName: "1540 Azn",
                        price: 1540,
                    }
                    
                ],
            },
            {
                percent: 4,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                    {
                        month: 3,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                     {
                        month: 4,
                        priceName: "1455 Azn",
                        price: 1455,
                    },
                    {
                        month: 5,
                        priceName: "1480 Azn",
                        price: 1480,
                    },
                    {
                        month: 6,
                        priceName: "1505 Azn",
                        price: 1505,
                    },
                     {
                        month: 7,
                        priceName: "1530 Azn",
                        price: 1530,
                    }
                    
                ],
            },
            {
                percent: 5,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                    {
                        month: 3,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                     {
                        month: 4,
                        priceName: "1445 Azn",
                        price: 1445,
                    },
                    {
                        month: 5,
                        priceName: "1470 Azn",
                        price: 1470,
                    },
                    {
                        month: 6,
                        priceName: "1495 Azn",
                        price: 1495,
                    },
                     {
                        month: 7,
                        priceName: "1520 Azn",
                        price: 1520,
                    }
                    
                ],
            },
            {
                percent: 6,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1405 Azn",
                        price: 1405,
                    },
                    {
                        month: 3,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                     {
                        month: 4,
                        priceName: "1435 Azn",
                        price: 1435,
                    },
                    {
                        month: 5,
                        priceName: "1460 Azn",
                        price: 1460,
                    },
                    {
                        month: 6,
                        priceName: "1485 Azn",
                        price: 1485,
                    },
                     {
                        month: 7,
                        priceName: "1510 Azn",
                        price: 1510,
                    }
                    
                ],
            },
            {
                percent: 7,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 3,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 4,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 5,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 6,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 7,
                        priceName: "1400 Azn",
                        price: 1400,
                    }
                    
                ],
            },
        ],
    },
    {
        id: 2,
        name: "2 Otaqlı",
        areas: [
            {
                id: 1,
                area: 76.83,
                room: 2,
                areaName: "76.83 m&sup2;",
            },
            {
                id: 2,
                area: 76.91,
                room: 2,
                areaName: "76.91 m&sup2;",
            },
            {
                id: 3,
                area: 78.46,
                room: 2,
                areaName: "78.46 m&sup2;",
            },
            {
                id: 4,
                area: 79.37,
                room: 2,
                areaName: "79.37 m&sup2;",
            },
            {
                id: 5,
                area: 79.75,
                room: 2,
                areaName: "79.75 m&sup2;",
            },
            {
                id: 6,
                area: 87.04,
                room: 2,
                areaName: "87.04 m&sup2;",
            },
            {
                id: 7,
                area: 87.24,
                room: 2,
                areaName: "87.24 m&sup2;",
            },
            
            
            {
                id: 7,
                area: 87.27,
                room: 2,
                areaName: "87.27 m&sup2;",
            },
            {
                id: 8,
                area: 87.28,
                room: 2,
                areaName: "87.28 m&sup2;",
            },
              {
                id: 9,
                area: 88.15,
                room: 2,
                areaName: "88.15 m&sup2;",
            },
            {
                id: 10,
                area: 88.73,
                room: 2,
                areaName: "88.73 m&sup2;",
            },
            {
                id: 11,
                area: 89.92,
                room: 2,
                areaName: "89.92 m&sup2;",
            },
            {
                id: 12,
                area: 89.98,
                room: 2,
                areaName: "89.98 m&sup2;",
            },
            {
                id: 13,
                area: 91,
                room: 2,
                areaName: "91.00 m&sup2;",
            },
            {
                id: 14,
                area: 91.68,
                room: 2,
                areaName: "91.68 m&sup2;",
            },
        ],
        months: [
            //   {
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
            }
        ],
        percents: [
            // {
            //     id: 1,
            //     percent: 20,
            //     percentName: "20%",
            // },
            {
                id: 2,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 3,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 4,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 5,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 6,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 7,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
        //   {
        //         percent: 1,
        //         months: [
        //             // {
        //             //     month: 1,
        //             //     priceName: "1200 Azn",
        //             //     price: 1200,
        //             // },
        //             {
        //                 month: 2,
        //                 priceName: "1240 Azn",
        //                 price: 1240,
        //             },
        //             {
        //                 month: 3,
        //                 priceName: "1250 Azn",
        //                 price: 1250,
        //             },
        //              {
        //                 month: 4,
        //                 priceName: "1275 Azn",
        //                 price: 1275,
        //             },
        //             {
        //                 month: 5,
        //                 priceName: "1300 Azn",
        //                 price: 1300,
        //             },
        //             {
        //                 month: 6,
        //                 priceName: "1325 Azn",
        //                 price: 1325,
        //             },
        //              {
        //                 month: 7,
        //                 priceName: "1350 Azn",
        //                 price: 1350,
        //             }
                    
        //         ],
        //     },
            {
                percent: 2,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                    {
                        month: 3,
                        priceName: "1450 Azn",
                        price: 1450,
                    },
                     {
                        month: 4,
                        priceName: "1475 Azn",
                        price: 1475,
                    },
                    {
                        month: 5,
                        priceName: "1500 Azn",
                        price: 1500,
                    },
                    {
                        month: 6,
                        priceName: "1525 Azn",
                        price: 1525,
                    },
                     {
                        month: 7,
                        priceName: "1550 Azn",
                        price: 1550,
                    }
                    
                ],
            },
            {
                percent: 3,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                    {
                        month: 3,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                     {
                        month: 4,
                        priceName: "1465 Azn",
                        price: 1465,
                    },
                    {
                        month: 5,
                        priceName: "1490 Azn",
                        price: 1490,
                    },
                    {
                        month: 6,
                        priceName: "1515 Azn",
                        price: 1515,
                    },
                     {
                        month: 7,
                        priceName: "1540 Azn",
                        price: 1540,
                    }
                ],
            },
            {
                percent: 4,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                    {
                        month: 3,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                     {
                        month: 4,
                        priceName: "1455 Azn",
                        price: 1455,
                    },
                    {
                        month: 5,
                        priceName: "1480 Azn",
                        price: 1480,
                    },
                    {
                        month: 6,
                        priceName: "1505 Azn",
                        price: 1505,
                    },
                     {
                        month: 7,
                        priceName: "1530 Azn",
                        price: 1530,
                    }
                    
                ],
            },
            {
                percent: 5,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                    {
                        month: 3,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                     {
                        month: 4,
                        priceName: "1445 Azn",
                        price: 1445,
                    },
                    {
                        month: 5,
                        priceName: "1470 Azn",
                        price: 1470,
                    },
                    {
                        month: 6,
                        priceName: "1495 Azn",
                        price: 1495,
                    },
                     {
                        month: 7,
                        priceName: "1520 Azn",
                        price: 1520,
                    }
                    
                ],
            },
            {
                percent: 6,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1405 Azn",
                        price: 1405,
                    },
                    {
                        month: 3,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                     {
                        month: 4,
                        priceName: "1435 Azn",
                        price: 1435,
                    },
                    {
                        month: 5,
                        priceName: "1460 Azn",
                        price: 1460,
                    },
                    {
                        month: 6,
                        priceName: "1485 Azn",
                        price: 1485,
                    },
                     {
                        month: 7,
                        priceName: "1510 Azn",
                        price: 1510,
                    }
                    
                ],
            },
            {
                percent: 7,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 3,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 4,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 5,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 6,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 7,
                        priceName: "1400 Azn",
                        price: 1400,
                    }
                    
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
                area: 93.58,
                room: 3,
                areaName: "93.58 m&sup2;",
            },
            {
                id: 2,
                area: 98.76,
                room: 3,
                areaName: "98.76 m&sup2;",
            },
             {
                id: 3,
                area: 98.93,
                room: 3,
                areaName: "98.93 m&sup2;",
            }, 
            {
                id: 4,
                area: 103.33,
                room: 3,
                areaName: "103.33 m&sup2;",
            },
             {
                id: 5,
                area: 107.67,
                room: 3,
                areaName: "107.67 m&sup2;",
            },
            {
                id: 6,
                area: 108.56,
                room: 3,
                areaName: "108.56 m&sup2;",
            },
        ],
        months: [
            // {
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
            }
        ],
        percents: [
        //   {
        //         id: 1,
        //         percent: 20,
        //         percentName: "20%",
        //     },
            {
                id: 2,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 3,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 4,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 5,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 6,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 7,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
        //   {
        //         percent: 1,
        //         months: [
        //             // {
        //             //     month: 1,
        //             //     priceName: "1200 Azn",
        //             //     price: 1200,
        //             // },
        //             {
        //                 month: 2,
        //                 priceName: "1240 Azn",
        //                 price: 1240,
        //             },
        //             {
        //                 month: 3,
        //                 priceName: "1250 Azn",
        //                 price: 1250,
        //             },
        //              {
        //                 month: 4,
        //                 priceName: "1275 Azn",
        //                 price: 1275,
        //             },
        //             {
        //                 month: 5,
        //                 priceName: "1300 Azn",
        //                 price: 1300,
        //             },
        //             {
        //                 month: 6,
        //                 priceName: "1325 Azn",
        //                 price: 1325,
        //             },
        //              {
        //                 month: 7,
        //                 priceName: "1350 Azn",
        //                 price: 1350,
        //             }
                    
        //         ],
        //     },
            {
                percent: 2,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                    {
                        month: 3,
                        priceName: "1450 Azn",
                        price: 1450,
                    },
                     {
                        month: 4,
                        priceName: "1475 Azn",
                        price: 1475,
                    },
                    {
                        month: 5,
                        priceName: "1500 Azn",
                        price: 1500,
                    },
                    {
                        month: 6,
                        priceName: "1525 Azn",
                        price: 1525,
                    },
                     {
                        month: 7,
                        priceName: "1550 Azn",
                        price: 1550,
                    }
                    
                ],
            },
            {
                percent: 3,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                    {
                        month: 3,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                     {
                        month: 4,
                        priceName: "1465 Azn",
                        price: 1465,
                    },
                    {
                        month: 5,
                        priceName: "1490 Azn",
                        price: 1490,
                    },
                    {
                        month: 6,
                        priceName: "1515 Azn",
                        price: 1515,
                    },
                     {
                        month: 7,
                        priceName: "1540 Azn",
                        price: 1540,
                    }
                    
                ],
            },
            {
                percent: 4,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                    {
                        month: 3,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                     {
                        month: 4,
                        priceName: "1455 Azn",
                        price: 1455,
                    },
                    {
                        month: 5,
                        priceName: "1480 Azn",
                        price: 1480,
                    },
                    {
                        month: 6,
                        priceName: "1505 Azn",
                        price: 1505,
                    },
                     {
                        month: 7,
                        priceName: "1530 Azn",
                        price: 1530,
                    }
                    
                ],
            },
            {
                percent: 5,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                    {
                        month: 3,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                     {
                        month: 4,
                        priceName: "1445 Azn",
                        price: 1445,
                    },
                    {
                        month: 5,
                        priceName: "1470 Azn",
                        price: 1470,
                    },
                    {
                        month: 6,
                        priceName: "1495 Azn",
                        price: 1495,
                    },
                     {
                        month: 7,
                        priceName: "1520 Azn",
                        price: 1520,
                    }
                    
                ],
            },
            {
                percent: 6,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1405 Azn",
                        price: 1405,
                    },
                    {
                        month: 3,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                     {
                        month: 4,
                        priceName: "1435 Azn",
                        price: 1435,
                    },
                    {
                        month: 5,
                        priceName: "1460 Azn",
                        price: 1460,
                    },
                    {
                        month: 6,
                        priceName: "1485 Azn",
                        price: 1485,
                    },
                     {
                        month: 7,
                        priceName: "1510 Azn",
                        price: 1510,
                    }
                    
                ],
            },
            {
                percent: 7,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 3,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 4,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 5,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 6,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 7,
                        priceName: "1400 Azn",
                        price: 1400,
                    }
                    
                ],
            },
        ],
    },
    {
        id: 4,
        name: "4 Otaqlı",
        areas: [
            {
                id: 1,
                area: 160.77,
                room: 4,
                areaName: "160.77 m&sup2;",
            },
            {
                id: 2,
                area: 161.59,
                room: 4,
                areaName: "161.59 m&sup2;",
            },
             {
                id: 3,
                area: 165.63,
                room: 4,
                areaName: "165.63 m&sup2;",
            },
        ],
        months: [
            // {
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
            }
        ],
        percents: [
        //   {
        //         id: 1,
        //         percent: 20,
        //         percentName: "20%",
        //     },
            {
                id: 2,
                percent: 30,
                percentName: "30%",
            },
            {
                id: 3,
                percent: 40,
                percentName: "40%",
            },
            {
                id: 4,
                percent: 50,
                percentName: "50%",
            },
            {
                id: 5,
                percent: 75,
                percentName: "75%",
            },
            {
                id: 6,
                percent: 90,
                percentName: "90%",
            },
            {
                id: 7,
                percent: 100,
                percentName: "100%",
            },
        ],
        prices: [
        //   {
        //         percent: 1,
        //         months: [
        //             // {
        //             //     month: 1,
        //             //     priceName: "1200 Azn",
        //             //     price: 1200,
        //             // },
        //             {
        //                 month: 2,
        //                 priceName: "1250 Azn",
        //                 price: 1250,
        //             },
        //             {
        //                 month: 3,
        //                 priceName: "1260 Azn",
        //                 price: 1260,
        //             },
        //              {
        //                 month: 4,
        //                 priceName: "1285 Azn",
        //                 price: 1285,
        //             },
        //             {
        //                 month: 5,
        //                 priceName: "1310 Azn",
        //                 price: 1310,
        //             },
        //             {
        //                 month: 6,
        //                 priceName: "1335 Azn",
        //                 price: 1335,
        //             },
        //              {
        //                 month: 7,
        //                 priceName: "1360 Azn",
        //                 price: 1360,
        //             }
                    
        //         ],
        //     },
            {
                percent: 2,
                months: [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                    {
                        month: 3,
                        priceName: "1450 Azn",
                        price: 1450,
                    },
                     {
                        month: 4,
                        priceName: "1475 Azn",
                        price: 1475,
                    },
                    {
                        month: 5,
                        priceName: "1500 Azn",
                        price: 1500,
                    },
                    {
                        month: 6,
                        priceName: "1525 Azn",
                        price: 1525,
                    },
                     {
                        month: 7,
                        priceName: "1550 Azn",
                        price: 1550,
                    }
                    
                ],
            },
            {
                percent: 3,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                    {
                        month: 3,
                        priceName: "1440 Azn",
                        price: 1440,
                    },
                     {
                        month: 4,
                        priceName: "1465 Azn",
                        price: 1465,
                    },
                    {
                        month: 5,
                        priceName: "1490 Azn",
                        price: 1490,
                    },
                    {
                        month: 6,
                        priceName: "1515 Azn",
                        price: 1515,
                    },
                     {
                        month: 7,
                        priceName: "1540 Azn",
                        price: 1540,
                    }
                    
                ],
            },
            {
                percent: 4,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                    {
                        month: 3,
                        priceName: "1430 Azn",
                        price: 1430,
                    },
                     {
                        month: 4,
                        priceName: "1455 Azn",
                        price: 1455,
                    },
                    {
                        month: 5,
                        priceName: "1480 Azn",
                        price: 1480,
                    },
                    {
                        month: 6,
                        priceName: "1505 Azn",
                        price: 1505,
                    },
                     {
                        month: 7,
                        priceName: "1530 Azn",
                        price: 1530,
                    }
                    
                ],
            },
            {
                percent: 5,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                    {
                        month: 3,
                        priceName: "1420 Azn",
                        price: 1420,
                    },
                     {
                        month: 4,
                        priceName: "1445 Azn",
                        price: 1445,
                    },
                    {
                        month: 5,
                        priceName: "1470 Azn",
                        price: 1470,
                    },
                    {
                        month: 6,
                        priceName: "1495 Azn",
                        price: 1495,
                    },
                     {
                        month: 7,
                        priceName: "1520 Azn",
                        price: 1520,
                    }
                    
                ],
            },
            {
                percent: 6,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1405 Azn",
                        price: 1405,
                    },
                    {
                        month: 3,
                        priceName: "1410 Azn",
                        price: 1410,
                    },
                     {
                        month: 4,
                        priceName: "1435 Azn",
                        price: 1435,
                    },
                    {
                        month: 5,
                        priceName: "1460 Azn",
                        price: 1460,
                    },
                    {
                        month: 6,
                        priceName: "1485 Azn",
                        price: 1485,
                    },
                     {
                        month: 7,
                        priceName: "1510 Azn",
                        price: 1510,
                    }
                    
                ],
            },
            {
                percent: 7,
                months:  [
                    // {
                    //     month: 1,
                    //     priceName: "1200 Azn",
                    //     price: 1200,
                    // },
                    {
                        month: 2,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 3,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 4,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 5,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                    {
                        month: 6,
                        priceName: "1400 Azn",
                        price: 1400,
                    },
                     {
                        month: 7,
                        priceName: "1400 Azn",
                        price: 1400,
                    }
                    
                ],
            },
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
    $_bina=$("#bina").val() || 1;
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
                                homePrice.innerHTML = formatNumber(((($_bina == 1 || $_bina == 2) ? month.price+50 :  month.price) * selectArea.area).toFixed(2))
                                initialPayment.innerHTML = 0 ;
                                paymentByMonth.innerHTML =0
                            } else {
                                let $_homeFixPrice = ((($_bina == 1 || $_bina == 2) ? month.price+50 :  month.price) * selectArea.area).toFixed(2);
                                let $_initialPrice =  (($_homeFixPrice*selectedPercent)/100).toFixed(2);
                                homePrice.innerHTML = ((($_bina == 1 || $_bina == 2) ? month.price+50 :  month.price) * selectArea.area).toFixed(2)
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
