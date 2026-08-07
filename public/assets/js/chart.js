document.addEventListener("DOMContentLoaded", function () {

    if (typeof rekap === "undefined") return;

    const sorted = Object.keys(rekap).sort((a,b)=>new Date(a)-new Date(b));

    const labels = [];
    const omset = [];
    const komisi = [];
    const profit = [];
    const transaksi = [];
    const item = [];

    sorted.forEach(function(key){

        labels.push(rekap[key].tanggal);

        omset.push(rekap[key].omset);
        komisi.push(rekap[key].komisi);
        profit.push(rekap[key].profit);

        transaksi.push(rekap[key].total_transaksi);
        item.push(rekap[key].total_item);

    });

    //=========================
    // Line Chart
    //=========================

    new Chart(document.getElementById("incomeChart"),{

        type:'line',

        data:{
            labels:labels,

            datasets:[

                {
                    label:'Omset',
                    data:omset,
                    borderColor:'#4e73df',
                    fill:false,
                    tension:.3
                },

                {
                    label:'Komisi Agent',
                    data:komisi,
                    borderColor:'#f6c23e',
                    fill:false,
                    tension:.3
                },

                {
                    label:'Profit',
                    data:profit,
                    borderColor:'#1cc88a',
                    fill:false,
                    tension:.3
                }

            ]
        },

        options:{
            responsive:true,
            plugins:{
                legend:{
                    position:'top'
                }
            },
            scales:{
                y:{
                    beginAtZero:true,
                    ticks:{
                        callback:(v)=>'Rp '+v.toLocaleString('id-ID')
                    }
                }
            }
        }

    });


    //=========================
    // Bar Chart
    //=========================

    new Chart(document.getElementById("transactionChart"),{

        type:'bar',

        data:{

            labels:labels,

            datasets:[

                {
                    label:'Transaksi',
                    data:transaksi,
                    backgroundColor:'#4e73df'
                },

                {
                    label:'Item',
                    data:item,
                    backgroundColor:'#1cc88a'
                }

            ]
        },

        options:{
            responsive:true
        }

    });


    //=========================
    // Pie Chart
    //=========================

    new Chart(document.getElementById("profitChart"),{

        type:'pie',

        data:{

            labels:[
                'Profit',
                'Komisi'
            ],

            datasets:[{

                data:[
                    summary.profit,
                    summary.komisi
                ],

                backgroundColor:[
                    '#4e73df',
                    '#f6c23e'
                ]

            }]

        },

        options:{
            responsive:true
        }

    });
    if (typeof userGrowth !== "undefined") {

        const growthLabels = [];
        const agentData = [];
        const clientData = [];
    
        userGrowth.forEach(function(item){
            growthLabels.push(item.tanggal);
            agentData.push(item.agent);
            clientData.push(item.client);
        });
    
        const maxValue = Math.max(...agentData, ...clientData, 1);
    
        new Chart(document.getElementById("userGrowthChart"), {
    
            type: "line",
    
            data: {
    
                labels: growthLabels,
    
                datasets: [
    
                    {
                        label: "Agent",
                        data: agentData,
                        borderColor: "#4e73df",
                        backgroundColor: "#4e73df",
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: "#4e73df",
                        pointBorderColor: "#ffffff",
                        pointBorderWidth: 2,
                        fill: false,
                        tension: 0.4
                    },
    
                    {
                        label: "Client",
                        data: clientData,
                        borderColor: "#1cc88a",
                        backgroundColor: "#1cc88a",
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: "#1cc88a",
                        pointBorderColor: "#ffffff",
                        pointBorderWidth: 2,
                        fill: false,
                        tension: 0.4
                    }
    
                ]
    
            },
    
            options: {
    
                responsive: true,
                maintainAspectRatio: false,
    
                interaction: {
                    mode: "index",
                    intersect: false
                },
    
                plugins: {
    
                    legend: {
                        position: "top",
                        labels: {
                            usePointStyle: true,
                            pointStyle: "circle",
                            padding: 20,
                            boxWidth: 10,
                            font: {
                                size: 13
                            }
                        }
                    },
    
                    tooltip: {
                        enabled: true
                    }
    
                },
    
                scales: {
    
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 0
                        }
                    },
    
                    y: {
    
                        beginAtZero: true,
                        suggestedMax: maxValue + 1,
    
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
    
                        grid: {
                            color: "#ececec"
                        }
    
                    }
    
                }
    
            }
    
        });
    
    }

});