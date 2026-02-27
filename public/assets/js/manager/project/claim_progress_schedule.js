export const ClaimProgressSchedule = {
    ClaimProgressScheduleValidation: function() {
        // Initialize flatpickr for date inputs
        $("#period_end").flatpickr({ minDate: "today", dateFormat: 'd-m-Y' });
        $(".variation_date, .payment_received, .claim_date").flatpickr({ dateFormat: 'd-m-Y' });

        // Initialize dropify for file input
        $('#claim_user_signature').dropify({
            messages: {
                'default': 'Upload Signature',
                'remove': 'Remove'
            }
        });

        const signatureFormat = ['png', 'jpeg', 'jpg'];

        // Initialize form validation
        $("#claim-progress-schedule").validate({
            ignore: "[contenteditable='true'].fr-element.fr-view",
            rules: {
                period_end: { required: true },
                original_contract_value: { required: true },
                total_amount_claim: { required: true },
                invoice_total: { required: true },
                claim_date: { required: true },
                claim_user_signature: {
                    required: true,
                    extension: signatureFormat.join('|')
                }
            }
        });

        // Bootstrap validation styles
        (function () {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    },

    ClaimProgressScheduleFilter: function() {
        $(document).ready(function() {
            $('#claim_progress_schedule_table').DataTable({
                paging: false,
                searching: false
            });

            $(document).on('click', '#clear-claim-progress-filter', function() {
                var dataTable = $('#claim_progress_schedule_table').DataTable();
                $('#item_number, #schedule_description, #unit, #code').val('');
                dataTable.search('').columns().search('').draw();
                $("#progress-schedule-filter-modal").modal('hide');
            });

            $(document).on('click', '.progress-schedule-filter', function() {
                $("#progress-schedule-filter-modal").modal('show');
            });

            // Event listener for export button click
            $(document).on('click', '#download_claim_progress_schedule_report_button', function() {
                ClaimProgressSchedule.DownlaodReport();
            });

            $('#filter-progress-schedule').on('click', function() {
                $("#variation_loader").show();
                var item_number = $('#item_number').val();
                var schedule_description = $('#schedule_description').val();
                var unit = $('#unit').val();
                var code = $('#code').val();

                $('#claim_progress_schedule_table tbody tr').hide().filter(function() {
                    var rowItemNumber = $(this).find('td:eq(0)').text();
                    var rowDescription = $(this).find('td:eq(1)').text();
                    var rowUnit = $(this).find('td:eq(3)').text();
                    var rowCode = $(this).find('td:eq(6)').text();

                    return (item_number === '' || rowItemNumber === item_number) &&
                           (schedule_description === '' || rowDescription.includes(schedule_description)) &&
                           (unit === '' || rowUnit === unit) &&
                           (code === '' || rowCode === code);
                }).show();
                
                $("#variation_loader").hide();
                $("#progress-schedule-filter-modal").modal('hide');
            });
        });
    },

    DownlaodReport: function() {
        var headers = [];
        $('#claim_progress_schedule_table thead th:not(:last-child)').each(function() {
            headers.push($(this).text().trim());
        });

        var filteredData = [headers];
        $('#claim_progress_schedule_table tbody tr:visible').each(function() {
            var rowData = [];
            $(this).find('td:not(:last-child)').each(function() {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Claim Progress Schedule Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    }
};



function DownloadClaimReport() {
    var headers = [];
    $('#claim_progress_schedule_table thead th:not(:last-child)').each(function() {
        headers.push($(this).text().trim());
    });

    var filteredData = [headers];
    $('#claim_progress_schedule_table tbody tr:visible').each(function() {
        var rowData = [];
        $(this).find('td:not(:last-child)').each(function() {
            rowData.push($(this).text().trim());
        });
        filteredData.push(rowData);
    });

    var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Claim Progress Schedule Report.csv");
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link);
}

$(document).on('click', '#downlaod_claim_progress_schedule_report_button', function() {
    DownloadClaimReport();
});

function ClaimProgressScheduleValidation() {
    // Initialize flatpickr for date inputs
    $("#period_end").flatpickr({ minDate: "today", dateFormat: 'd-m-Y' });
    $(".variation_date, .payment_received, .claim_date").flatpickr({ dateFormat: 'd-m-Y' });

    // Initialize dropify for file input
    $('#claim_user_signature').dropify({
        messages: {
            'default': 'Upload Signature',
            'remove': 'Remove'
        }
    });

    const signatureFormat = ['png', 'jpeg', 'jpg'];

    // Initialize form validation
    $("#claim-progress-schedule").validate({
        ignore: "[contenteditable='true'].fr-element.fr-view",
        rules: {
            period_end: { required: true },
            original_contract_value: { required: true },
            total_amount_claim: { required: true },
            invoice_total: { required: true },
            claim_date: { required: true },
            claim_user_signature: {
                required: true,
                extension: signatureFormat.join('|')
            }
        }
    });

    // Bootstrap validation styles
    (function () {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
}

let isDataTableInitialized = false;

    $(document).ready(function() {
        if (!isDataTableInitialized) {
            $('#claim_progress_schedule_table').DataTable({
                paging: false,
                searching: false
            });
            isDataTableInitialized = true;
        }
        $(document).on('click', '.progress-schedule-filter', function() {
            $("#progress-schedule-filter-modal").modal('show');
        });
        $(document).on('click', '#clear-claim-progress-filter', function() {
            var dataTable = $('#claim_progress_schedule_table').DataTable();
            $('#item_number, #schedule_description, #unit, #code').val('');
            dataTable.search('').columns().search('').draw();
            $("#progress-schedule-filter-modal").modal('hide');
        });
        $(document).on('click', '#download_claim_progress_schedule_report_button', function() {
            DownloadReport();
        });
        $('#filter-progress-schedule').on('click', function() {
            $("#variation_loader").show();
            var item_number = $('#item_number').val();
            var schedule_description = $('#schedule_description').val();
            var unit = $('#unit').val();
            var code = $('#code').val();

            $('#claim_progress_schedule_table tbody tr').hide().filter(function() {
                var rowItemNumber = $(this).find('td:eq(0)').text();
                var rowDescription = $(this).find('td:eq(1)').text();
                var rowUnit = $(this).find('td:eq(3)').text();
                var rowCode = $(this).find('td:eq(6)').text();

                return (item_number === '' || rowItemNumber === item_number) &&
                       (schedule_description === '' || rowDescription.includes(schedule_description)) &&
                       (unit === '' || rowUnit === unit) &&
                       (code === '' || rowCode === code);
            }).show();
            
            $("#variation_loader").hide();
            $("#progress-schedule-filter-modal").modal('hide');
        });
    });

    function DownloadReport() {
        var headers = [];
        $('#claim_progress_schedule_table thead th:not(:last-child)').each(function() {
            headers.push($(this).text().trim());
        });

        var filteredData = [headers];
        $('#claim_progress_schedule_table tbody tr:visible').each(function() {
            var rowData = [];
            $(this).find('td:not(:last-child)').each(function() {
                rowData.push($(this).text().trim());
            });
            filteredData.push(rowData);
        });

        var csvContent = "data:text/csv;charset=utf-8," + filteredData.map(row => row.join(',')).join('\n');
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Claim_Progress_Schedule_Report.csv");
        document.body.appendChild(link); // Required for Firefox
        link.click();
        document.body.removeChild(link);
    }
