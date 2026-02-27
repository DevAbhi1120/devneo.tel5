$(document).ready(function(){

    $('#timesheet_list_table').DataTable({
        'paging':false,
        "buttons": ["excel","pdf"]
    }).buttons().container().appendTo('#timesheet_list_table_wrapper .col-md-6:eq(0)');

    var ctx = document.getElementById('hourlyWorkChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ChartLabel,
                datasets: [{
                    label: 'Average Hours Worked',
                    data: ChartData,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });
 });
