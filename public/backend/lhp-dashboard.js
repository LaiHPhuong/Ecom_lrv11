(function ($) {
    "use strict";
    var LHP = {};
    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.createChart = (label, data) => {

        let canvas = document.getElementById('barChart')
        let ctx = canvas.getContext('2d')

        if(window.myBarChart){
            window.myBarChart.destroy();
        }

        let chartData = {
            labels: label,
            datasets: [
                {
                    label: "Doanh thu",
                    // backgroundColor: 'rgba(26,179,148,0.5)',
                    // borderColor: "rgba(26,179,148,0.7)",
                    // pointBackgroundColor: "rgba(26,179,148,1)",
                    pointBorderColor: "#fff",
                    data: data
                }
            ]
        }

        let chartOption = {
            tooltips: {
              callbacks: {
                    label: function(tooltipItem, data) {
                        var value = tooltipItem.yLabel;
                        value = value.toString();
                        value = value.split(/(?=(?:...)*$)/);
                        value = value.join('.');
                        return value + ' đ';
                    }
              } 
            }, 
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        callback: function(value) {
                            value = value.toString().split(/(?=(?:...)*$)/).join('.');
                            return value;
                        }
                    }
                },
                x: {
                    ticks: {
                        // You can add custom tick settings here if needed
                    }
                }
            }
        }

        window.myBarChart = new Chart(ctx, {type: 'bar', data: chartData, options:chartOption});

    }

    LHP.changeChart = () => {
        $(document).on('click', '.chartButton', function(e){
            e.preventDefault()
            let button = $(this)
            let chartType = button.attr('data-chart')
            $('.chartButton').removeClass('active')
            button.addClass('active')
            LHP.callChart(chartType)
        })
    }

    LHP.callChart = (chartType) => {
        $.ajax({
            type        : 'GET',
            url         :  'ajax/order/chart',
            data		: {
                chartType : chartType
            },
            dataType    : 'json',
            success: function(response){

                LHP.createChart(response.label, response.data)
            }
        });
    }


    $(document).ready(function () {
        LHP.createChart(label, data);
        LHP.changeChart();

    });
})(jQuery);
