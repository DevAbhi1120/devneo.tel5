$(document).ready(function(){

    $('#employee_list_table').DataTable({
        'paging':false,
        "buttons": ["excel","pdf"]
    }).buttons().container().appendTo('#employee_list_table_wrapper .col-md-6:eq(0)');
    // Assuming you have data for average employment periods in a JavaScript variable named 'employmentData'



    var data = {
        labels: ['Average Employment Period'],
        datasets: [{
            label: 'Months',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            data: [chartData] // Average employment period data
        }]
    };

    // Configuration options
    var options = {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    };

    // Get the canvas element
    var ctx = document.getElementById('employmentPeriodChart').getContext('2d');

    // Create the chart
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: data,
        options: options
    });


    var ctx = document.getElementById('salaryIncreaseChart').getContext('2d');

    var labels = saleryLabel;
    var increases = saleryData;

    var data = {
        labels: labels,
        datasets: [{
            label: 'Salary Increase',
            data: increases,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    };

    var options = {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    };

    var myChart = new Chart(ctx, {
        type: 'bar',
        data: data,
        options: options
    });
});
