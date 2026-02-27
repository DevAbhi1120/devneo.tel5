$(document).ready(function(){
    $('#assets_datatable').DataTable({
        'paging':false,
        "buttons": ["excel","pdf"]
    }).buttons().container().appendTo('#assets_datatable_wrapper .col-md-6:eq(0)');

    var ctx = document.getElementById('officeAssetsChart').getContext('2d');
    var leaveChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: assetLabel,
            datasets: [{
                label: 'Office Assets',
                data: assetData,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
 })

