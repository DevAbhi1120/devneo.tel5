export const Diary = {
  AddNewDiaryValidation: function () {
    $(document).delegate(".add-new-diary", "click", function () {
      if ($("#add-new-diary").valid()) {
        var diary_date = $("#diary_date").val();
        var project_id = $("#project_id").val();
        var uid = $(this).data("uid");
        var role = $(this).data("action");
        var submitted_by = $("#submitted_by").val();

        var route_url =
          "/admin/diary/create/" +
          diary_date +
          "/" +
          submitted_by +
          "/" +
          uid +
          "-" +
          project_id;
        window.location.href = route_url;
      }
    });

    var signature_format = ["png", "jpeg", "jpg"];
    $("form[name='submit-diary']").validate({
      ignore: "[contenteditable='true'].fr-element.fr-view",
      rules: {
        signature: {
          required: true,
          extension: signature_format.join("|"),
        },
      },
      messages: {
        signature: {
          required: "Please upload signature",
          extension: "Only png,jpg format is allowed.",
        },
      },
    });

    (function () {
      "use strict";
      var forms = document.querySelectorAll(".needs-validation");
      Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener(
          "submit",
          function (event) {
            if (!form.checkValidity()) {
              event.preventDefault();
              event.stopPropagation();
            }
          },
          false
        );
      });
    })();
  },

  ProjectOnchange: function () {
    $("#signature").dropify({
      messages: {
        default: "",
        remove: "Remove",
      },
    });

    $(".docket").dropify({
      messages: {
        default: "Upload",
        remove: "Remove",
      },
    });

    $(document).delegate("#project_number", "change", function () {
      var length = $(document).find(".project_assign_btn").length;
      var project_number = $(this).val();
      if (length > 0 && project_number != "") {
        var url = "/admin/diary/create/" + project_number;
        var obj = $(document).find(".project_assign_btn");
        $("#add_diary").remove();
        obj.append(
          '<a class="btn btn-primary" id="add_diary" href="' +
            url +
            '"><i class="fa fa-plus-circle"></i> Add Diary</a>'
        );
      } else {
        $("#add_diary").remove();
      }
    });

    $(document).delegate("#labour_type", "change", function () {
      var val = $(this).val();
      if (val != "") {
        var selectedOption = $(this).find("option:selected");
        var route_url = selectedOption.data("route");
        window.location.href = route_url;
      }
    });

    $(document).delegate(".add-labour-modal", "click", function () {
      $("#labour-type-modal").modal("show");
    });
  },

  DiaryAdd: function () {
    $("#diary_date").flatpickr({
      dateFormat: "d-m-Y",
      defaultDate: new Date(),
    });

    $(".diary_labour_date").flatpickr({
      dateFormat: "d-m-Y",
      maxDate: new Date().fp_incr(-1),
    });

    $("#submitted_by").on("change", function () {
      var val = $(this).val();
      if (val != "") {
        $(".add-new-diary").removeClass("disabled");
      } else {
        $(".add-new-diary").addClass("disabled");
      }
    });

    //$('.start_time').clockTimePicker();
    //$('.finish_time').clockTimePicker();
    Diary.LabourTableClone();
  },

  displayResult: function (item, url) {
    if (item.value) {
      $.ajax({
        type: "POST",
        url: url,
        data: { id: item.value },
        dataType: "json",
        async: false,
        success: function (response) {
          if (response) {
            console.log(response);
          }
        },
        error: function (err) {},
      });
    }
  },

  // this will execute after loading template data

  LabourTableClone: function () {
    if ($("#labour_table tbody tr").length == 1) {
      $("#labour_table thead tr:last").append('<th class="last"></th>');
    }

    if ($("#labour_table").find(".list_form_table").length == 1) {
      $("#labour_table").find("thead tr").append("<th></th>");
    }

    $(document).on("click", ".list_form_table td:last .fa-trash", function () {
      $(this).closest("tr").remove();
      if ($("#labour_table tbody tr").length === 1) {
        $("#labour_table th.last").remove();
      }
    });

    $(document).on("click", ".remove_labour_code", function () {
      $(this).closest("tr").remove();
    });

    $(document).on("click", ".remove_plant_code", function () {
      $(this).closest("tr").remove();
    });

    $(document).on("click", ".remove_material_code", function () {
      $(this).closest("tr").remove();
    });

    // ADD THIS: Checkbox handler for Company/Private mutual exclusion
    $(document).on(
      "change",
      'input[type="checkbox"][name*="labour[travel]"]',
      function () {
        if ($(this).is(":checked")) {
          // Get the data-group to find other checkboxes in same row
          var group = $(this).attr("data-group");
          // Uncheck other checkboxes with the same data-group
          $('input[type="checkbox"][data-group="' + group + '"]')
            .not(this)
            .prop("checked", false);
        }
      }
    );
  },

  LabourCodeOptionCount: function () {
    var selectBox = $("#labour_table tbody tr:first").find(
      "td:nth-child(5) select"
    );
    var options = selectBox.children("option");
    var optionCount = 0;
    options.each(function () {
      if ($(this).val() !== "") {
        optionCount++;
      }
    });
    return optionCount;
  },

  LabourCodehourRowCount: function (row_id) {
    var rowCount = $('tr.list_form_table[data-rowid="' + row_id + '"]').length;
    return rowCount + 1;
  },

  MaterialCodeOptionCount: function () {
    var selectBox = $("#labour_table tbody tr:first").find(
      "td:nth-child(6) select"
    );
    var options = selectBox.children("option");
    var optionCount = 0;
    options.each(function () {
      if ($(this).val() !== "") {
        optionCount++;
      }
    });
    return optionCount;
  },

  MaterialQtyRowCount: function (row_id) {
    var rowCount = $('tr.list_form_table[data-rowid="' + row_id + '"]').length;
    return rowCount + 1;
  },

  LabourType: function () {
    $(document).delegate("#labour_type", "change", function () {
      var text = $(this).find("option:selected").text();
      if ($(this).val() != "") {
        $(".dailydiaryentry-labour-section").show();
        $(".dailydiaryentry-labour-section").find("h2").text(text);
      } else {
        $(".dailydiaryentry-labour-section").hide();
      }
    });
  },

  InitializeDatatable: function () {
    $.ajaxSetup({
      headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
      },
    });
    let table = "#labour_diary_list_table";
    let hide_modal = "";
    let count = $(table).data("count");
    let columns = [
      { mData: "s_no" },
      { mData: "diary_date" },
      { mData: "submitted_by" },
      { mData: "status" },
      { mData: "action" },
    ];
    if (count > 0) {
      if ($(table).find(".filters").length == 0) {
        $(table + " thead tr")
          .clone(true)
          .addClass("filters")
          .appendTo(table + " thead");
        $(".filters").find("th:eq(0),th:eq(4)").empty();
      }
    }
    let action = $(table).data("action");
    $(table).DataTable({
      columnDefs: [
        {
          targets: "_all",
          orderable: true,
        },
        {
          targets: ":not(.filters) :input",
          orderable: false,
        },
      ],
      orderCellsTop: true,
      order: [[2, "desc"]],
      processing: true,
      pageLength: 20,
      language: {
        loadingRecords: "&nbsp;",
        processing: '<div class="ajaxspinner"></div>',
      },
      serverSide: true,
      searching: true,
      bLengthChange: false,
      ajax: {
        url: action,
        type: "post",
        dataType: "json",
      },
      aoColumns: columns,
      fixedHeader: false,
      initComplete: function () {
        var api = this.api();
        api
          .columns([1, 2, 3])
          .eq(0)
          .each(function (colIdx) {
            var cell = $(table)
              .find(".filters th")
              .eq($(api.column(colIdx).header()).index());
            var title = $(cell).text();
            if (colIdx == 3) {
              Diary.StatusFilterHtml(cell, colIdx);
            } else {
              $(cell).html(
                '<input type="text" id="diary_labour_' +
                  colIdx +
                  '" class="form-control filter-input search-flatpickr" placeholder="Search ' +
                  title +
                  '" />'
              );
            }

            $(table)
              .find(
                "#diary_labour_" + colIdx,
                $(".filters th").eq($(api.column(colIdx).header()).index())
              )
              .off("keyup change")
              .on("keyup change", function (e) {
                e.stopPropagation();
                $(this).attr("title", $(this).val());
                var regexr = "{filter_search}";
                var cursorPosition = this.selectionStart;
                api
                  .column(colIdx)
                  .search(
                    this.value != "" ? this.value : "",
                    this.value != "",
                    this.value == ""
                  )
                  .draw();
                if (this.value.length > 0) {
                  $(".clear-code-category-filter").show();
                } else {
                  $(".clear-code-category-filter").hide();
                }
              });
            $("#diary_labour_1").flatpickr({ dateFormat: "d-m-Y" });
          });
      },
    });
    $(table).tooltip({
      selector: "[data-toggle=tooltip]",
    });
  },

  InitializePlantDatatable: function () {
    $.ajaxSetup({
      headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
      },
    });
    let table = "#plant_diary_list_table";
    let hide_modal = "";
    let count = $(table).data("count");
    let columns = [
      { mData: "s_no" },
      { mData: "diary_date" },
      { mData: "submitted_by" },
      { mData: "status" },
      { mData: "action" },
    ];
    if (count > 0) {
      if ($(table).find(".filters").length == 0) {
        $(table + " thead tr")
          .clone(true)
          .addClass("filters")
          .appendTo(table + " thead");
        $(".filters").find("th:eq(0),th:eq(4)").empty();
      }
    }
    let action = $(table).data("action");
    $(table).DataTable({
      columnDefs: [
        {
          targets: "_all",
          orderable: true,
        },
        {
          targets: ":not(.filters) :input",
          orderable: false,
        },
      ],
      orderCellsTop: true,
      order: [[2, "desc"]],
      processing: true,
      pageLength: 20,
      language: {
        loadingRecords: "&nbsp;",
        processing: '<div class="ajaxspinner"></div>',
      },
      serverSide: true,
      searching: true,
      bLengthChange: false,
      ajax: {
        url: action,
        type: "post",
        dataType: "json",
      },
      aoColumns: columns,
      fixedHeader: false,
      initComplete: function () {
        var api = this.api();
        api
          .columns([1, 2, 3])
          .eq(0)
          .each(function (colIdx) {
            var cell = $(table)
              .find(".filters th")
              .eq($(api.column(colIdx).header()).index());
            var title = $(cell).text();
            if (colIdx == 3) {
              Diary.StatusFilterHtml(cell, colIdx);
            } else {
              $(cell).html(
                '<input type="text" id="diary_labour_' +
                  colIdx +
                  '" class="form-control filter-input search-flatpickr" placeholder="Search ' +
                  title +
                  '" />'
              );
            }
            $(table)
              .find(
                "#diary_labour_" + colIdx,
                $(".filters th").eq($(api.column(colIdx).header()).index())
              )
              .off("keyup change")
              .on("keyup change", function (e) {
                e.stopPropagation();
                $(this).attr("title", $(this).val());
                var regexr = "{filter_search}";
                var cursorPosition = this.selectionStart;
                api
                  .column(colIdx)
                  .search(
                    this.value != "" ? this.value : "",
                    this.value != "",
                    this.value == ""
                  )
                  .draw();
                if (this.value.length > 0) {
                  $(".clear-code-category-filter").show();
                } else {
                  $(".clear-code-category-filter").hide();
                }
              });
            $("#diary_labour_1").flatpickr({ dateFormat: "d-m-Y" });
          });
      },
    });
    $(table).tooltip({
      selector: "[data-toggle=tooltip]",
    });
  },

  InitializeMaterialDatatable: function () {
    $.ajaxSetup({
      headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
      },
    });
    let table = "#material_diary_list_table";
    let hide_modal = "";
    let count = $(table).data("count");
    let columns = [
      { mData: "s_no" },
      { mData: "diary_date" },
      { mData: "submitted_by" },
      { mData: "status" },
      { mData: "action" },
    ];
    if (count > 0) {
      if ($(table).find(".filters").length == 0) {
        $(table + " thead tr")
          .clone(true)
          .addClass("filters")
          .appendTo(table + " thead");
        $(".filters").find("th:eq(0),th:eq(4)").empty();
      }
    }
    let action = $(table).data("action");
    $(table).DataTable({
      columnDefs: [
        {
          targets: "_all",
          orderable: true,
        },
        {
          targets: ":not(.filters) :input",
          orderable: false,
        },
      ],
      orderCellsTop: true,
      order: [[2, "desc"]],
      processing: true,
      pageLength: 20,
      language: {
        loadingRecords: "&nbsp;",
        processing: '<div class="ajaxspinner"></div>',
      },
      serverSide: true,
      searching: true,
      bLengthChange: false,
      ajax: {
        url: action,
        type: "post",
        dataType: "json",
      },
      aoColumns: columns,
      fixedHeader: false,
      initComplete: function () {
        var api = this.api();
        api
          .columns([1, 2, 3])
          .eq(0)
          .each(function (colIdx) {
            var cell = $(table)
              .find(".filters th")
              .eq($(api.column(colIdx).header()).index());
            var title = $(cell).text();
            if (colIdx == 3) {
              Diary.StatusFilterHtml(cell, colIdx);
            } else {
              $(cell).html(
                '<input type="text" id="diary_material_' +
                  colIdx +
                  '" class="form-control filter-input search-flatpickr select2" placeholder="Search ' +
                  title +
                  '" />'
              );
            }

            $(table)
              .find(
                "#diary_material_" + colIdx,
                $(".filters th").eq($(api.column(colIdx).header()).index())
              )
              .off("keyup change")
              .on("keyup change", function (e) {
                e.stopPropagation();
                $(this).attr("title", $(this).val());
                var regexr = "{filter_search}";
                var cursorPosition = this.selectionStart;
                api
                  .column(colIdx)
                  .search(
                    this.value != "" ? this.value : "",
                    this.value != "",
                    this.value == ""
                  )
                  .draw();
                if (this.value.length > 0) {
                  $(".clear-code-category-filter").show();
                } else {
                  $(".clear-code-category-filter").hide();
                }
              });
            $("#diary_material_1").flatpickr({ dateFormat: "d-m-Y" });
          });
      },
    });
    $(table).tooltip({
      selector: "[data-toggle=tooltip]",
    });
  },

  StatusFilterHtml: function (cell, colIdx) {
    $(cell).html(
      '<select id="diary_material_' +
        colIdx +
        '" class="form-select"><option value="">SELECT</option><option value="1">TO BE APPROVED</option><option value="2">APPROVED</option><option value="3">REJECTED</option></select>'
    );
  },

  MainDatatable: function () {
    $.ajaxSetup({
      headers: {
        "X-CSRF-TOKEN": jQuery('meta[name="csrf-token"]').attr("content"),
      },
    });

    let table = "#diary_list";
    let count = $(table).data("count");
    let action = $(table).data("action");

    let columns = [
      { mData: "diary_date" },
      { mData: "submitted_by" },
      { mData: "status" },
      { mData: "project_name" },
      { mData: "project_number" },
      { mData: "action" },
      { mData: "submit_to_diary" },
    ];

    // Destroy existing instance
    if ($.fn.DataTable.isDataTable(table)) {
      $(table).DataTable().destroy();
    }

    // Create filter row
    if (count > 0) {
      if ($(table).find(".filters").length == 0) {
        $(table + " thead tr")
          .clone(true)
          .addClass("filters")
          .appendTo(table + " thead");
        $(".filters")
          .find("th:eq(0),th:eq(3),th:eq(4),th:eq(5),th:eq(6)")
          .empty();
      }
    }

    // Initialize DataTable
    let dataTable = $(table).DataTable({
      columnDefs: [
        {
          targets: [0, 1],
          orderable: true,
        },
        {
          targets: "_all",
          orderable: false,
        },
        {
          targets: 2,
          render: function (data, type, row, meta) {
            if (row.show_dropdown) {
              if (type === "display") {
                let statusOptions = [
                  { value: 1, text: "Pending" },
                  { value: 2, text: "Approved" },
                  { value: 3, text: "Rejected" },
                ];
                let options = statusOptions
                  .map((option) => {
                    let selected = data == option.value ? "selected" : "";
                    return `<option value="${option.value}" ${selected}>${option.text}</option>`;
                  })
                  .join("");
                return `
                                <select class="form-control status-dropdown" data-id="${row.diary_id}">
                                    <option value="0">Update status</option>
                                    ${options}
                                </select>
                            `;
              }
            } else {
              return '<span class="pending">Pending</span>';
            }
            return data;
          },
        },
      ],
      orderCellsTop: true,
      order: [
        [0, "desc"],
        [1, "desc"],
      ],
      processing: true,
      serverSide: true, // ← Server-side processing
      searching: true,
      paging: true, // ← Force enable pagination
      pageLength: 20, // ← 20 records per page
      bLengthChange: false,
      displayStart: 0, // ← Start at first record
      deferRender: true, // ← ADD: Don't render all at once
      language: {
        loadingRecords: "&nbsp;",
        processing: '<div class="ajaxspinner"></div>',
      },
      ajax: {
        url: action,
        type: "post",
        dataType: "json",
        error: function (xhr, error, thrown) {
          console.error("DataTable Error:", error, thrown);
        },
      },
      columns: columns, // ← Changed from aoColumns to columns
      fixedHeader: false,
      initComplete: function () {
        var api = this.api();
        api
          .columns([1, 2])
          .eq(0)
          .each(function (colIdx) {
            var cell = $(table)
              .find(".filters th")
              .eq($(api.column(colIdx).header()).index());
            var title = $(cell).text();
            if (colIdx == 2) {
              Diary.StatusFilterHtml(cell, colIdx);
            } else {
              $(cell).html(
                '<input type="text" id="diary_material_' +
                  colIdx +
                  '" class="form-control filter-input search-flatpickr" placeholder="Search ' +
                  title +
                  '" />'
              );
            }
            $(table)
              .find("#diary_material_" + colIdx)
              .off("keyup change")
              .on("keyup change", function (e) {
                e.stopPropagation();
                api.column(colIdx).search(this.value).draw();
              });
            $("#diary_material_0").flatpickr({ dateFormat: "d-m-Y" });
          });
      },
    });

    // Tooltip
    $(table).tooltip({
      selector: "[data-toggle=tooltip]",
    });

    // Status dropdown handler
    $(table).on("change", ".status-dropdown", function () {
      var status = $(this).val();
      var id = $(this).data("id");
      $.ajax({
        url: diaryStatusUpdate,
        method: "POST",
        data: {
          id: id,
          status: status,
          _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
          dataTable.ajax.reload(null, false); // ← Reload without resetting page
        },
        error: function (xhr) {
          console.log(xhr.responseText);
        },
      });
    });

    Diary.ActionColumnDisbaleSortable(table);
  },

  ActionColumnDisbaleSortable: function (table) {
    var lastTh = $(table + " thead tr").find("th:last");
    lastTh
      .removeAttr("class")
      .removeAttr("tabindex")
      .removeAttr("aria-controls")
      .removeAttr("rowspan")
      .removeAttr("colspan")
      .removeAttr("style")
      .removeAttr("aria-label");
    lastTh.attr("id", "not_sortable");
  },
};

$(document).ready(function () {
  $("form").validate({
    rules: {
      "weather_conditions[]": {
        required: true,
        minlength: 1,
      },
      number_of_personnels: {
        required: true,
        min: 1,
      },
    },
    messages: {
      "weather_conditions[]": {
        required: "Please select at least one weather condition.",
      },
      number_of_personnels: {
        required: "Please enter the number of personnel on site.",
        min: "Please enter a valid number of personnel.",
      },
    },
    errorPlacement: function (error, element) {
      error.appendTo(element.closest(".custom-control"));
    },
  });
});

$(document).ready(function () {
  function calculateTotalTime(row) {
    const startTime = row.find(".start_time").val();
    const finishTime = row.find(".finish_time").val();
    const breakTime = parseFloat(row.find(".break_time").val()) || 0;
    if (startTime && finishTime) {
      let start = moment(startTime, "HH:mm");
      let finish = moment(finishTime, "HH:mm");
      if (finish.isBefore(start)) {
        finish.add(1, "day");
      }
      if (start.isValid() && finish.isValid()) {
        const totalMinutes = finish.diff(start, "minutes") - breakTime * 60;
        const totalHours = totalMinutes / 60;
        row
          .find(".total_time")
          .val(totalHours > 0 ? totalHours.toFixed(2) : "0.00");
        row
          .find(".total_code_hour")
          .val(totalHours > 0 ? totalHours.toFixed(2) : "0.00");
      } else {
        row.find(".total_time").val("0.00");
        row.find(".total_code_hour").val("0.00");
      }
    }
  }
  $(document).on(
    "change",
    ".start_time, .finish_time, .break_time",
    function () {
      const row = $(this).closest("tr");
      calculateTotalTime(row);
    }
  );
});

$(document).ready(function () {
  $(document).on("change", ".docket", function () {
    let file = this.files[0];
    let errorContainerTd = $(this).closest("td").find(".error-message");
    let errorContainerCol6 = $(this).closest(".col-6").find(".error-message");

    if (file) {
      let fileType = file.type;
      if (fileType !== "application/pdf") {
        errorContainerTd
          .text("Only PDF format is allowed!")
          .css("color", "red");
        errorContainerCol6
          .text("Only PDF format is allowed!")
          .css("color", "red");
        $(this).val("");
      } else {
        errorContainerTd.text("");
        errorContainerCol6.text("");
      }
    }
  });

  $(document).ready(function () {
    $("#subcontractor_diary_add").on("submit", function (e) {
      let isValid = true;
      $(".docket").each(function () {
        let $input = $(this);
        let errorContainer = $input.closest("td").find(".error-message");
        if ($input.prop("required") && !$input.val()) {
          errorContainer.text("Docket file is required!").css("color", "red");
          $input.css("border", "1px solid red");
          isValid = false;
        } else {
          errorContainer.text("");
          $input.css("border", "");
        }
      });
      $("input[required]:not(.docket)").each(function () {
        let $input = $(this);
        let errorContainer = $input.closest("td").find(".error-message");
        if (errorContainer.length === 0) {
          errorContainer = $('<small class="error-message d-block mt-1"></small>');
          $input.closest("td").append(errorContainer);
        }
        if (!$input.val()) {
          errorContainer.text("This field is required").css("color", "red");
          $input.css("border", "1px solid red");
          isValid = false;
        } else {
          errorContainer.text("");
          $input.css("border", "");
        }
      });
      $("select[required]").each(function () {
        let $select = $(this);
        let $select2Container = $select.next(".select2-container");
        let $error = $select.closest("td").find(".error-message");
        if ($error.length === 0) {
          $error = $('<small class="error-message d-block mt-1"></small>');
          $select.closest("td").append($error);
        }
        if (!$select.val()) {
          $select2Container.css("border", "1px solid red");
          $error.text("This field is required").css("color", "red");
          isValid = false;
        } else {
          $select2Container.css("border", "");
          $error.text("");
        }
      });
      if (!isValid) {
        e.preventDefault();
      }
    });
    $(".docket").on("input", function () {
      let $input = $(this);
      let errorContainer = $input.closest("td").find(".error-message");
      if ($input.val()) {
        errorContainer.text("");
        $input.css("border", "");
      }
    });
    $("input[required]:not(.docket)").on("input", function () {
      let $input = $(this);
      let errorContainer = $input.closest("td").find(".error-message");
      if ($input.val()) {
        errorContainer.text("");
        $input.css("border", "");
      }
    });
    $("select[required]").on("change", function () {
      let $select = $(this);
      let $select2Container = $select.next(".select2-container");
      if ($select.val()) {
        $select2Container.css("border", "");
      }
    });
  });
});

$(document).ready(function () {
  $(document).on("change", 'input[name="labour[travel][]"]', function () {
    var group = $(this).data("group");
    $('input[name="labour[travel][]"][data-group="' + group + '"]')
      .not(this)
      .prop("checked", false);
  });
});

let rowCounter = 1;
let rowIndex = 0;
$("#addRow").click(function () {
  rowCounter++;
  rowIndex++;
  let employeeOptions = '<option value="">SELECT</option>';
  $.each(employees, function (index, employee) {
    employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
  });
  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${rowCounter}">
                <td>
                    <select name="labour[name][]" class="form-select employee_name select2" required>
                        ${employeeOptions}
                    </select>
                </td>
                <td>
                    <input type="time" name="labour[start_time][]" required class="form-control start_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" name="labour[break_time][]" value="0.5" required 
                        onkeypress="return event.charCode >= 8 && event.charCode <= 57" 
                        class="form-control break_time" placeholder="---">
                </td>
                <td>
                    <input type="time" name="labour[finish][]" required class="form-control finish_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" readonly name="labour[hour][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" 
                        onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || 
                                    (event.charCode === 45 && this.value.length === 0) || 
                                    (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && 
                                    (this.value.indexOf('.') <= 2)) && this.value.length < 6" 
                        maxlength="5" class="form-control total_time" placeholder="---">
                </td>
                <td>
                    <select name="labour[code][${rowIndex}][]" class="form-select select2" required>
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${rowIndex}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus addCodeHoursBtn" style="color:green"></i>
                    <div class="error"></div>
                </td>
                <td>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" id="labour_travel_${rowCounter}_0" data-group=${rowCounter}>
                        <label class="form-check-label" for="labour_travel_${rowCounter}_0">Company</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" id="labour_travel_${rowCounter}_1" data-group=${rowCounter}>
                        <label class="form-check-label" for="labour_travel_${rowCounter}_1">Private</label>
                    </div>
                </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;

  $("#labour_table tbody").append(newRow);
  $(".select2").select2();
  //$('.start_time').clockTimePicker();
  //$('.finish_time').clockTimePicker();
});

let rowCounterEdit = $("#labour_table").find(".main-row").length - 1;
let rowIndexEdit = $("#labour_table").find(".main-row").length - 1;
$("#editRow").click(function () {
  rowCounterEdit++;
  rowIndexEdit++;
  let employeeOptions = '<option value="">SELECT</option>';
  $.each(employees, function (index, employee) {
    employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
  });
  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${rowCounterEdit}">
                <td>
                    <select name="labour[name][]" class="form-select employee_name select2" required>
                        ${employeeOptions}
                    </select>
                </td>
                <td>
                    <input type="time" name="labour[start_time][]" required class="form-control start_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" name="labour[break_time][]" value="0.5" required 
                        onkeypress="return event.charCode >= 8 && event.charCode <= 57" 
                        class="form-control break_time" placeholder="---">
                </td>
                <td>
                    <input type="time" name="labour[finish][]" required class="form-control finish_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" readonly name="labour[hour][]" required oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control total_time" placeholder="---">
                </td>
                <td>
                    <select name="labour[code][${rowIndexEdit}][]" class="form-select select2" required>
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${rowIndexEdit}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green"></i>
                    <div class="error"></div>
                </td>
                <td>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" id="labour_travel_${rowCounterEdit}_0" data-group=${rowCounterEdit}>
                        <label class="form-check-label" for="labour_travel_${rowCounterEdit}_0">Company</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" id="labour_travel_${rowCounterEdit}_1" data-group=${rowCounterEdit}>
                        <label class="form-check-label" for="labour_travel_${rowCounterEdit}_1">Private</label>
                    </div>
                </td>
		<td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#labour_table tbody").append(newRow);
  $(".select2").select2();
});

$(document).ready(function () {
  $("#labour_table").on("click", ".fa-trash-alt", function () {
    let row = $(this).closest("tr");
    let rowId = row.attr("data-row-id");
    row.addClass("to-remove");
    $(`tr.extra-code-row[data-row-id="${rowId}"]`).remove();
    row.remove();
  });
});

$(document).on("click", ".addCodeHoursBtn", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <select name="labour[code][${rowIndex}][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${rowIndex}][1][]" required oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';"onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 &&(this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".editCodeHoursBtn", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let rowIndex1 =
    $(this).closest("tr.main-row").prevAll("tr.main-row").length + 1;
  let rowIndexEdit = rowIndex1 === 1 ? 0 : rowIndex1 - 1;
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <select name="labour[code][${rowIndexEdit}][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${rowIndexEdit}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || 
                        (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" 
                        maxlength="5" class="form-control hours_per_code" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".remove-btn", function () {
  $(this).closest("tr").remove();
});

const rowCount = $("#labour_table tbody tr").length;
$("#labour_table tbody tr").each(function (index) {
  if (rowCount > 1) {
    $(this).find(".fa-trash-alt").show();
  } else {
    $(this).find(".fa-trash-alt").hide();
  }
});

$("#labour_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-rowid="${rowId}"]`).remove();
});

$(document).on("click", ".remove-extra-row-btn", function () {
  $(this).closest("tr").remove();
});

$("#labour_diary_add, #labour_diary_edit").submit(function (e) {
  e.preventDefault();
  let isValid = true;
  $(".error").text("");
  $("#labour_table tbody .main-row").each(function () {
    let rowId = $(this).data("row-id");
    let totalHours = $(this).find(".total_time").val();
    let hoursPerCode = $(this)
      .find(".hours_per_code")
      .map(function () {
        return $(this).val();
      })
      .get();
    let extraRows = $(this).nextUntil(".main-row");
    hoursPerCode = hoursPerCode.concat(
      extraRows
        .map(function () {
          return $(this).find(".hours_per_code").val();
        })
        .get()
    );
    let sumOfHoursPerCode = hoursPerCode.reduce(
      (acc, value) => acc + parseFloat(value || 0),
      0
    );
    if (parseFloat(totalHours) !== sumOfHoursPerCode) {
      $(`#labour_table tbody tr[data-row-id="${rowId}"] .error`)
        .text("HRS ENTERED MUST MATCH HRS TOTAL.")
        .css("color", "red");
      isValid = false;
    } else {
      $(`#labour_table tbody tr[data-row-id="${rowId}"] .error`).text("");
    }
  });
  if (isValid) {
    $(this).unbind("submit").submit();
  }
});

$(document).ready(function () {
  $(document).on("change", 'input[name="labour[travel][]"]', function () {
    var group = $(this).data("group");
    $('input[name="labour[travel][]"][data-group="' + group + '"]')
      .not(this)
      .prop("checked", false);
  });
});
let lhCounter = 1;
let lhrowIndex = 0;
$(".labour_hire_add_row").click(function () {
  lhCounter++;
  lhrowIndex++;
  let employeeOptions = '<option value="">SELECT</option>';
  $.each(employees, function (index, employee) {
    employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
  });
  let supplierOptions = '<option value="">SELECT</option>';
  $.each(suppliers, function (index, supplier) {
    supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
  });
  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${lhCounter}">
                <td>
                    <select name="labour[name][]" class="form-select employee_name select2" required>
                        ${employeeOptions}
                    </select>
                </td>
                <td>
                    <select name="labour[supplier][]" class="form-select select2" required>
                        ${supplierOptions}
                    </select>
                </td>
                <td>
                    <input type="time" name="labour[start_time][]" required class="form-control start_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" name="labour[break_time][]" value="0.5" required 
                        onkeypress="return event.charCode >= 8 && event.charCode <= 57" 
                        class="form-control break_time" placeholder="---">
                </td>
                <td>
                    <input type="time" name="labour[finish][]" required class="form-control finish_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" readonly name="labour[hour][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" 
                        onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" 
                        maxlength="5" class="form-control total_time" placeholder="---">
                </td>
                <td>
                    <select name="labour[code][${lhrowIndex}][]" class="form-select select2" required>
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${lhrowIndex}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus labour-hire-add_more" style="color:green; font-size:20px !important;"></i>
                    <div class="error"></div>
                </td>
                <td>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" id="labour_travel_${lhCounter}_0" data-group=${lhCounter}>
                        <label class="form-check-label" for="labour_travel_${lhCounter}_0">Company</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" id="labour_travel_${lhCounter}_1" data-group=${lhCounter}>
                        <label class="form-check-label" for="labour_travel_${lhCounter}_1">Private</label>
                    </div>
                </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#labour_hire_table tbody").append(newRow);
  $(".select2").select2();
});

let lhEditCounter = $("#labour_hire_table").find(".main-row").length - 1;
let lhEditRowIndex = $("#labour_hire_table").find(".main-row").length - 1;
$(".labour_hire_edit_row").click(function () {
  lhEditCounter++;
  lhEditRowIndex++;
  let employeeOptions = '<option value="">SELECT</option>';
  $.each(employees, function (index, employee) {
    employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
  });
  let supplierOptions = '<option value="">SELECT</option>';
  $.each(suppliers, function (index, supplier) {
    supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
  });
  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${lhEditCounter}">
                <td>
                    <select name="labour[name][]" class="form-select employee_name select2" required>
                        ${employeeOptions}
                    </select>
                </td>
                <td>
                    <select name="labour[supplier][]" class="form-select select2" required>
                        ${supplierOptions}
                    </select>
                </td>
                <td>
                    <input type="time" name="labour[start_time][]" required class="form-control start_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" name="labour[break_time][]" value="0.5" required 
                        onkeypress="return event.charCode >= 8 && event.charCode <= 57" 
                        class="form-control break_time" placeholder="---">
                </td>
                <td>
                    <input type="time" name="labour[finish][]" required class="form-control finish_time" placeholder="---" />
                </td>
                <td>
                    <input type="text" readonly name="labour[hour][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control total_time" placeholder="---">
                </td>
                <td>
                    <select name="labour[code][${lhEditRowIndex}][]" class="form-select select2" required>
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${lhEditRowIndex}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus labour-hire-edit_more" style="color:green; font-size:20px !important;"></i>
                    <div class="error"></div>
                </td>
                <td>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" id="labour_travel_${lhEditCounter}_0" data-group=${lhEditCounter}>
                        <label class="form-check-label" for="labour_travel_${lhEditCounter}_0">Company</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" id="labour_travel_${lhEditCounter}_1" data-group=${lhEditCounter}>
                        <label class="form-check-label" for="labour_travel_${lhEditCounter}_1">Private</label>
                    </div>
                </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#labour_hire_table tbody").append(newRow);
  $(".select2").select2();
});

$(document).ready(function () {
  $("#labour_hire_table").on("click", ".fa-trash-alt", function () {
    const rowId = $(this).closest("tr").data("row-id");
    $(this).closest("tr").remove();
    $(`.extra-code-row[data-row-id="${rowId}"]`).remove();
  });
});

$(document).on("click", ".labour-hire-add_more", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });

  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td> 
                <td></td>
                <td>
                    <select name="labour[code][${lhrowIndex}][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${lhrowIndex}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" 
                        onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || 
                        (event.charCode === 45 && this.value.length === 0) || 
                        (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && 
                        (this.value.indexOf('.') <= 2)) && this.value.length < 6" 
                        maxlength="5" class="form-control hours_per_code" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".labour-hire-edit_more", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  let rowIndex1 =
    $(this).closest("tr.main-row").prevAll("tr.main-row").length + 1;
  let lhEditRowIndex = rowIndex1 === 1 ? 0 : rowIndex1 - 1;
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td> 
                <td></td>
                <td>
                    <select name="labour[code][${lhEditRowIndex}][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="labour[code_hour][${lhEditRowIndex}][1][]" required 
                        oninput="if (parseFloat(this.value) > 99.99 || this.value == 0) this.value = '';" 
                        onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || 
                        (event.charCode === 45 && this.value.length === 0) || 
                        (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && 
                        (this.value.indexOf('.') <= 2)) && this.value.length < 6" 
                        maxlength="5" class="form-control hours_per_code" placeholder="Type">
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".remove-btn", function () {
  $(this).closest("tr").remove();
});

const lhrowCount = $("#labour_hire_table tbody tr").length;
$("#labour_hire_table tbody tr").each(function (index) {
  if (lhrowCount > 1) {
    $(this).find(".fa-trash-alt").show();
  } else {
    $(this).find(".fa-trash-alt").hide();
  }
});

$("#labour_hire_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-rowid="${rowId}"]`).remove();
});
$(document).on("click", ".remove-extra-row-btn", function () {
  $(this).closest("tr").remove();
});

$("#labour_hire_diary_add").submit(function (e) {
  e.preventDefault();
  let isValid = true;
  $(".error").text("");
  $("#labour_hire_table tbody .main-row").each(function () {
    let rowId = $(this).data("row-id");
    let totalHours = $(this).find(".total_time").val();
    $(this)
      .find("select[required]")
      .each(function () {
        if (!$(this).val()) {
          $(this).closest("td").find(".error").text("This field is required");
          isValid = false;
        }
      });

    let hoursPerCode = $(this)
      .find(".hours_per_code")
      .map(function () {
        return $(this).val();
      })
      .get();

    let extraRows = $(this).nextUntil(".main-row");
    hoursPerCode = hoursPerCode.concat(
      extraRows
        .map(function () {
          return $(this).find(".hours_per_code").val();
        })
        .get()
    );

    let sumOfHoursPerCode = hoursPerCode.reduce(
      (acc, value) => acc + parseFloat(value || 0),
      0
    );

    if (parseFloat(totalHours) !== sumOfHoursPerCode) {
      $(this)
        .find(".error")
        .last()
        .text("HRS ENTERED MUST MATCH HRS TOTAL.")
        .css("color", "red");
      // $(`#labour_hire_table tbody tr[data-row-id="${rowId}"] .error`).text("HRS ENTERED MUST MATCH HRS TOTAL.").css("color", "red");
      isValid = false;
    }
  });

  if (isValid) {
    $(this).unbind("submit").submit();
  }
});

$("#labour_hire_table").on("change", "select", function () {
  $(this).removeClass("error-field");
  $(this).closest("td").find(".error").text("");
});

$("#labour_hire_table").on("input", "input", function () {
  $(this).removeClass("error-field");
  $(this).closest("td").find(".error").text("");
});

let dpCounter = 1;
let dprowIndex = 0;
$(".dry_plant_add_row").click(function () {
  dpCounter++;
  dprowIndex++;
  let assetOptions = '<option value="">SELECT</option>';
  $.each(assets, function (index, asset) {
    assetOptions += `<option value="${asset.id}" data-description="${asset.asset_name}">${asset.asset_code}</option>`;
  });
  let supplierOptions = '<option value="">SELECT</option>';
  $.each(suppliers, function (index, supplier) {
    supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
  });
  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${dpCounter}">
                <td><i class="fa fa-qrcode"></i> OR ENTER </td>
                <td>
                    <select name="plant[supplier][${dprowIndex}]" class="form-select select2" required>
                        ${supplierOptions}
                    </select>
                </td>
                <td>
                    <select name="plant[asset][]" class="form-select asset-select select2" required>
                        ${assetOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" required />
                </td>
                <td>
                    <select type="number" name="plant[type][]" class="form-control" required >
                        <option value="-1">Select Qty</option>
                        <option value="0">0</option>
                        <option value="0.25">0.25</option>
                        <option value="0.5">0.5</option>
                        <option value="0.75">0.75</option>
                        <option value="1">1</option>
                    </select>
                </td>
                <td>
                    <select name="plant[code][${dprowIndex}][]" class="form-select select2" required>
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <select type="number" name="plant[qty][${dprowIndex}][]" class="form-control" required >
                        <option value="-1">Select Qty Per Code</option>
                        <option value="0">0</option>
                        <option value="0.25">0.25</option>
                        <option value="0.5">0.5</option>
                        <option value="0.75">0.75</option>
                        <option value="1">1</option>
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus add_more_plant_code" style="color:green; font-size:20px !important"></i>
                    <div class="error"></div>
                </td>
        	 	<td>
                    <input type="file" name="plant[prestart][]"  accept=
	               "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
             	</td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#labour_plant_table tbody").append(newRow);
  $(".select2").select2();
  $(".docket").dropify({
    messages: {
      default: "Upload",
      remove: "Remove",
    },
  });
  $(".start_time").clockTimePicker();
  $(".finish_time").clockTimePicker();
});
let dpEditCounter = $("#labour_plant_table").find(".main-row").length - 1;
let dpEditRowIndex = $("#labour_plant_table").find(".main-row").length - 1;
$(".dry_plant_edit_row").click(function () {
  dpEditCounter++;
  dpEditRowIndex++;

  let assetOptions = '<option value="">SELECT</option>';
  $.each(assets, function (index, asset) {
    assetOptions += `<option value="${asset.id}" data-description="${asset.asset_name}">${asset.asset_code}</option>`;
  });
  let supplierOptions = '<option value="">SELECT</option>';
  $.each(suppliers, function (index, supplier) {
    supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
  });
  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${dpEditCounter}">
                <td><i class="fa fa-qrcode"></i> OR ENTER </td>
                <td>
                    <select name="plant[supplier][${dpEditRowIndex}]" class="form-select select2" required>
                        ${supplierOptions}
                    </select>
                </td>
                <td>
                    <select name="plant[asset][]" class="form-select asset-select select2" required>
                        ${assetOptions}
                    </select>
                </td>
                <td>
                    <input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" required />
                </td>
                <td>
                    <select type="number" name="plant[type][]" class="form-control" required >
                        <option value="-1">Select Qty</option>
                        <option value="0">0</option>
                        <option value="0.25">0.25</option>
                        <option value="0.5">0.5</option>
                        <option value="0.75">0.75</option>
                        <option value="1">1</option>
                    </select>
                </td>
                <td>
                    <select name="plant[code][${dpEditRowIndex}][]" class="form-select select2" required>
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <select type="number" name="plant[qty][${dpEditRowIndex}][1][]" class="form-control" required >
                        <option value="-1">Select Qty Per Code</option>
                        <option value="0">0</option>
                        <option value="0.25">0.25</option>
                        <option value="0.5">0.5</option>
                        <option value="0.75">0.75</option>
                        <option value="1">1</option>
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus edit_more_plant_code" style="color:green; font-size:20px !important"></i>
                    <div class="error"></div>
                </td>
        	 	<td>
                    <input type="file" name="plant[prestart][]"  accept=
	               "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control" required />
             	</td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#labour_plant_table tbody").append(newRow);
  $(".select2").select2();
  $(".docket").dropify({
    messages: {
      default: "Upload",
      remove: "Remove",
    },
  });
  $(".start_time").clockTimePicker();
  $(".finish_time").clockTimePicker();
});

$(document).ready(function () {
  $("#labour_plant_table").on("click", ".fa-trash-alt", function () {
    $(this).closest("tr").remove();
  });
});

$(document).on("click", ".add_more_plant_code", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });

  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <select name="plant[code][${dprowIndex}][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <select type="number" name="plant[qty][${dprowIndex}][]" class="form-control" required >
                        <option value="-1">Select Qty Per Code</option>
                        <option value="0">0</option>
                        <option value="0.25">0.25</option>
                        <option value="0.5">0.5</option>
                        <option value="0.75">0.75</option>
                        <option value="1">1</option>
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".edit_more_plant_code", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  let rowIndex1 =
    $(this).closest("tr.main-row").prevAll("tr.main-row").length + 1;
  let dpEditRowIndex = rowIndex1 === 1 ? 0 : rowIndex1 - 1;
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <select name="plant[code][${dpEditRowIndex}][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <select type="number" name="plant[qty][${dpEditRowIndex}][1][]" class="form-control" required >
                        <option value="-1">Select Qty Per Code</option>
                        <option value="0">0</option>
                        <option value="0.25">0.25</option>
                        <option value="0.5">0.5</option>
                        <option value="0.75">0.75</option>
                        <option value="1">1</option>
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".remove-btn", function () {
  $(this).closest("tr").remove();
});

const dprowCount = $("#labour_plant_table tbody tr").length;
$("#labour_plant_table tbody tr").each(function (index) {
  if (dprowCount > 1) {
    $(this).find(".fa-trash-alt").show();
  } else {
    $(this).find(".fa-trash-alt").hide();
  }
});

$("#labour_plant_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-rowid="${rowId}"]`).remove();
});
$(document).on("click", ".remove-extra-row-btn", function () {
  $(this).closest("tr").remove();
});

$(document).on("change", ".asset-select", function () {
  var description = $(this).find(":selected").data("description") || "";
  $(this).closest("tr").find(".description-input").val(description);
});

$(document).on("click", ".remove-row", function () {
  $(this).closest("tr").remove();
});

let mCounter = 1;
let mIndex = 0;
$("#mrow").click(function () {
  mCounter++;
  mIndex++;
  let supplierOptions = '<option value="">SELECT</option>';
  $.each(suppliers, function (index, supplier) {
    supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
  });

  let categoryOptions = '<option value="">SELECT</option>';
  $.each(productCategories, function (index, category) {
    categoryOptions += `<option value="${category.id}">${category.name}</option>`;
  });

  let unitOptions = '<option value="">SELECT</option>';
  $.each(units, function (index, unit) {
    unitOptions += `<option value="${unit.id}">${unit.name}</option>`;
  });

  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code_name}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${mCounter}">
            	<td>
	    			<select name="material[supplier][]" class="form-select select2" >
	                     ${supplierOptions}
	                </select>
                </td>
                <td>
	    			<select name="material[category][]" class="form-select categorySelect select2" id="categorySelect"  >
	                     ${categoryOptions}
	                </select>
                </td>
                <td>
        			<select name="material[product][]" class="form-select productSelect select2" id="productSelect" >
	                     <option value="">SELECT</option>
	                </select>
                </td>
        	 	<td>
	    			<select name="material[unit][]" class="form-select select-units select2" >
	                     ${unitOptions}
	                </select>
                    <input type="text" name="material[other][]"  class="form-control other-unit-input" placeholder="Type" style="display: none;">
                </td>
        		<td>
			       <input type="text" name="material[qty][${mIndex}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type">
			    </td>
                <td>
                     <select name="material[code][${mIndex}][]" class="form-select select2" >
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus add_more_material_code" style="color:green; font-size:20px !important"></i>
                    <div class="error"></div>
                </td>
	        	<td>
	               <input type="text" name="material[docket_number][]"  class="form-control" placeholder="Docket Number">
	            </td>
	            <td>
	               <input type="file" name="material[docket][]"  accept=
	               "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket"  />
	            </td>
	            <td>
                    <div class="sub text-center">
                        <input type="checkbox" id="confirm_qty_${mCounter}" name="material[confirm_qty][]" value="2" >
                        <label for="confirm_qty_${mCounter}" class="form-label"> </label>
                    </div>
                </td>
                <td>
                    <div class="sub text-center">
                        <input type="checkbox" id="confirm_quality_${mCounter}" name="material[confirm_quality][]" value="2" >
                        <label for="confirm_quality_${mCounter}" class="form-label"> </label>
                    </div>
                </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#material_labour_table tbody").append(newRow);
  $(".select2").select2();
  $(".docket").dropify({
    messages: {
      default: "Upload",
      remove: "Remove",
    },
  });
  $(".start_time").clockTimePicker();
  $(".finish_time").clockTimePicker();
});

let mEditCounter = $("#material_labour_table").find(".main-row").length - 1;
let mEditIndex = $("#material_labour_table").find(".main-row").length - 1;
$("#mEditRow").click(function () {
  mEditCounter++;
  mEditIndex++;
  let supplierOptions = '<option value="">SELECT</option>';
  $.each(suppliers, function (index, supplier) {
    supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
  });

  let categoryOptions = '<option value="">SELECT</option>';
  $.each(productCategories, function (index, category) {
    categoryOptions += `<option value="${category.id}">${category.name}</option>`;
  });

  let unitOptions = '<option value="">SELECT</option>';
  $.each(units, function (index, unit) {
    unitOptions += `<option value="${unit.id}">${unit.name}</option>`;
  });

  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code_name}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${mEditCounter}">
            	<td>
	    			<select name="material[supplier][]" class="form-select select2" >
	                     ${supplierOptions}
	                </select>
                </td>
                <td>
	    			<select name="material[category][]" class="form-select categorySelect select2" id="categorySelect"  >
	                     ${categoryOptions}
	                </select>
                </td>
                <td>
        			<select name="material[product][]" class="form-select productSelect select2" id="productSelect" >
	                     <option value="">SELECT</option>
	                </select>
                </td>
        	 	<td>
	    			<select name="material[unit][]" class="form-select select-units select2" >
	                     ${unitOptions}
	                </select>
                    <input type="text" name="material[other][]"  class="form-control other-unit-input" placeholder="Type" style="display: none;">
                </td>
        		<td>
			       <input type="text" name="material[qty][${mEditIndex}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type">
			    </td>
                <td>
                     <select name="material[code][${mEditIndex}][]" class="form-select select2" >
                        ${labourCodeOptions}
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-plus edit_more_material_code" style="color:green; font-size:20px !important"></i>
                    <div class="error"></div>
                </td>
	        	<td>
	               <input type="text" name="material[docket_number][]" class="form-control" placeholder="Docket Number">
	            </td>
	            <td>
	               <input type="file" name="material[docket][]"  accept=
	               "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket"  />
	            </td>
	            <td>
                    <div class="sub text-center">
                        <input type="checkbox" id="confirm_qty_${mEditCounter}" name="material[confirm_qty][]" value="2" >
                        <label for="confirm_qty_${mEditCounter}" class="form-label"> </label>
                    </div>
                </td>
                <td>
                    <div class="sub text-center">
                        <input type="checkbox" id="confirm_quality_${mEditCounter}" name="material[confirm_quality][]" value="2" >
                        <label for="confirm_quality_${mEditCounter}" class="form-label"> </label>
                    </div>
                </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#material_labour_table tbody").append(newRow);
  $(".select2").select2();
  $(".docket").dropify({
    messages: {
      default: "Upload",
      remove: "Remove",
    },
  });
  $(".start_time").clockTimePicker();
  $(".finish_time").clockTimePicker();
});

$("#material_labour_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-rowid="${rowId}"]`).remove();
});

$(document).on("click", ".add_more_material_code", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code_name}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
        	    <td>
                    <input type="text" name="material[qty][${mIndex}][1][]" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control hours_per_code" placeholder="Type">
                </td>
                <td>
                    <select name="material[code][${mIndex}][]" class="form-select select2" >
                        ${selectOptions}
                    </select>
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".edit_more_material_code", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let rowIndex1 =
    $(this).closest("tr.main-row").prevAll("tr.main-row").length + 1;
  let mEditIndex = rowIndex1 === 1 ? 0 : rowIndex1 - 1;
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code_name}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
        	    <td>
                    <input type="text" onkeypress="return event.charCode >= 8 &amp;&amp; event.charCode <= 57" name="material[qty][${mEditIndex}][1][]" class="form-control hours_per_code" placeholder="Type">
                </td>
                <td>
                    <select name="material[code][${mEditIndex}][]" class="form-select select2" >
                        ${selectOptions}
                    </select>
                </td>
                
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".remove-btn", function () {
  $(this).closest("tr").remove();
});

const mCount = $("#material_labour_table tbody tr").length;
$("#material_labour_table tbody tr").each(function (index) {
  if (mCount > 1) {
    $(this).find(".fa-trash-alt").show();
  } else {
    $(this).find(".fa-trash-alt").hide();
  }
});

$("#material_labour_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-row-id="${rowId}"]`).remove();
});

$(document).on("click", ".remove-extra-row-btn", function () {
  $(this).closest("tr").remove();
});

$("#material_diary_add").submit(function (e) {
  e.preventDefault();
  let isValid = true;
  $(".error").text("");
  if (isValid) {
    $(this).unbind("submit").submit();
  }
});

$(document).on("change", ".select-units", function () {
  var selectedOption = $(this).find(":selected");
  if (selectedOption.val() == 12) {
    $(this).closest("tr").find(".other-unit-input").show().focus();
  } else {
    $(this).closest("tr").find(".other-unit-input").hide();
  }
});

let sCounter = 1;
let sIndex = 0;
$("#srow").click(function () {
  sCounter++;
  sIndex++;

  let businessOptions = '<option value="">SELECT</option>';
  $.each(businessNames, function (index, business) {
    businessOptions += `<option value="${business.id}">${business.name}</option>`;
  });

  let assetOptions = '<option value="">SELECT</option>';
  $.each(assets, function (index, asset) {
    assetOptions += `<option value="${asset.id}">${asset.asset_code}</option>`;
  });

  let workOptions = '<option value="">SELECT</option>';
  $.each(worksType, function (index, work) {
    workOptions += `<option value="${work.id}">${work.name}</option>`;
  });

  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });

  let unitCodeOptions = '<option value="">SELECT</option>';
  $.each(units, function (index, unit) {
    unitCodeOptions += `<option value="${unit.id}">${unit.name}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${sCounter}">
            	<td>
	    			<select name="subcontractor[subcont][]" class="form-select select2" required>
	                     ${businessOptions}
	                </select>
                </td>
                <td>
	    			<select name="subcontractor[asset][]" class="form-select select2" required>
	                     ${assetOptions}
	                </select>
                </td>
                <td>
	    			<select name="subcontractor[work_type][]" class="form-select select2" required>
	                     ${workOptions}
	                </select>
                </td>
        	 	<td>
        			<select name="subcontractor[unit][]" class="form-select select-units select2" required>
	                    ${unitCodeOptions}
	                </select>
                    <input type="text" name="subcontractor[other][]" class="form-control other-unit-input" placeholder="Type" style="display: none;">
                <td>
        			<select name="subcontractor[code][${sIndex}][1][]" class="form-select select2" required>
	                     ${labourCodeOptions}
	                </select>
                </td>
        		<td>
        		  <input type="text" name="subcontractor[qty][${sIndex}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required />
			    </td>
                <td>
                    <i class="fa-solid fa-circle-plus add_more_subcontractor" style="color:green; font-size:20px;"></i>
                    <div class="error"></div>
                </td>

	        	<td>
        		   <input type="text" name="subcontractor[docket_number][]"  class="form-control" placeholder="---" required />
	            </td>
	            <td>
        			<input type="file" name="subcontractor[docket][]"  accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
                    <small class="error-message"></small>
	            </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#subcontractor_table tbody").append(newRow);
  $(".select2").select2();
  $(".docket").dropify({
    messages: {
      default: "Upload",
      remove: "Remove",
    },
  });
});

let sEditCounter = $("#subcontractor_table").find(".main-row").length - 1;
let sEditIndex = $("#subcontractor_table").find(".main-row").length - 1;
$("#sEditRow").click(function () {
  sEditCounter++;
  sEditIndex++;

  let businessOptions = '<option value="">SELECT</option>';
  $.each(businessNames, function (index, business) {
    businessOptions += `<option value="${business.id}">${business.name}</option>`;
  });

  let assetOptions = '<option value="">SELECT</option>';
  $.each(assets, function (index, asset) {
    assetOptions += `<option value="${asset.id}">${asset.asset_code}</option>`;
  });

  let workOptions = '<option value="">SELECT</option>';
  $.each(worksType, function (index, work) {
    workOptions += `<option value="${work.id}">${work.name}</option>`;
  });

  let labourCodeOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });

  let unitCodeOptions = '<option value="">SELECT</option>';
  $.each(units, function (index, unit) {
    unitCodeOptions += `<option value="${unit.id}">${unit.name}</option>`;
  });
  const newRow = `
            <tr class="main-row" data-row-id="${sEditCounter}">
            	<td>
	    			<select name="subcontractor[subcont][]" class="form-select select2" required>
	                     ${businessOptions}
	                </select>
                </td>
                <td>
	    			<select name="subcontractor[asset][]" class="form-select select2" required>
	                     ${assetOptions}
	                </select>
                </td>
                <td>
	    			<select name="subcontractor[work_type][]" class="form-select select2" required>
	                     ${workOptions}
	                </select>
                </td>
        	 	<td>
        			<select name="subcontractor[unit][]" class="form-select select-units select2" required>
	                    ${unitCodeOptions}
	                </select>
                    <input type="text" name="subcontractor[other][]" class="form-control other-unit-input" placeholder="Type" style="display: none;">
                <td>
        			<select name="subcontractor[code][${sEditIndex}][1][]" class="form-select select2" required>
	                     ${labourCodeOptions}
	                </select>
                </td>
        		<td>
        		  <input type="text" name="subcontractor[qty][${sEditIndex}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required />
			    </td>
                <td>
                    <i class="fa-solid fa-circle-plus edit_more_subcontractor" style="color:green; font-size:20px;"></i>
                    <div class="error"></div>
                </td>
	        	<td>
        		   <input type="text" name="subcontractor[docket_number][]"  class="form-control" placeholder="---" required />
	            </td>
	            <td>
        			<input type="file" name="subcontractor[docket][]"  accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
                    <small class="error-message"></small>
	            </td>
                <td>
                    <i class="fa fa-trash-alt"></i>
                </td>
            </tr>
        `;
  $("#subcontractor_table tbody").append(newRow);
  $(".select2").select2();
  $(".docket").dropify({
    messages: {
      default: "Upload",
      remove: "Remove",
    },
  });
});

$("#subcontractor_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-row-id="${rowId}"]`).remove();
});

$(document).on("click", ".add_more_subcontractor", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <select name="subcontractor[code][${sIndex}][1][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>
        		<td>
        			<input type="text" name="subcontractor[qty][${sIndex}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required />
                </td>
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".edit_more_subcontractor", function () {
  const row = $(this).closest("tr");
  let rowId = row.attr("data-row-id");
  let rowIndex1 =
    $(this).closest("tr.main-row").prevAll("tr.main-row").length + 1;
  let sEditIndex = rowIndex1 === 1 ? 0 : rowIndex1 - 1;
  let selectOptions = '<option value="">SELECT</option>';
  $.each(labourLeaveCode, function (index, LCode) {
    selectOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
  });
  const newCodeRow = `
            <tr class="extra-code-row" data-rowid="${rowId}">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
        	
                <td>
                    <select name="subcontractor[code][${sEditIndex}][1][]" class="form-select select2" required>
                        ${selectOptions}
                    </select>
                </td>

        		<td>
        			<input type="text" name="subcontractor[qty][${sEditIndex}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required />
                </td>
                
                <td>
                    <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
                </td>
            </tr>
        `;
  row.after(newCodeRow);
  $(".select2").select2();
});

$(document).on("click", ".remove-btn", function () {
  $(this).closest("tr").remove();
});

const sCount = $("#subcontractor_table tbody tr").length;
$("#subcontractor_table tbody tr").each(function (index) {
  if (sCount > 1) {
    $(this).find(".fa-trash-alt").show();
  } else {
    $(this).find(".fa-trash-alt").hide();
  }
});

$("#subcontractor_table").on("click", ".fa-trash-alt", function () {
  const rowId = $(this).closest("tr").data("row-id");
  $(this).closest("tr").remove();
  $(`.extra-code-row[data-rowid="${rowId}"]`).remove();
});
$(document).on("click", ".remove-extra-row-btn", function () {
  $(this).closest("tr").remove();
});

$(document).ready(function () {
  $("#material_diary_add").on("submit", function (event) {
    $("input[type='checkbox']").removeAttr("required");
  });
});

$(document).ready(function () {
  let $dateInput = $("#diary_labour_neo_date");
  let $clearBtn = $("#clear_labour_neo_date");
  $dateInput.on("input change", function () {
    if ($(this).val()) {
      $clearBtn.show();
    } else {
      $clearBtn.hide();
    }
  });
  $clearBtn.on("click", function () {
    $dateInput.val("");
    $clearBtn.hide();
    $("#notes").val("");
    $("table tbody").html(`
                <tr class="main-row">
                    <td>
                        <select name="labour[name][]" class="form-select employee_name select2" required>
                            <option value="">SELECT</option>
                            ${employees
                              .map(
                                (emp) =>
                                  `<option value="${emp.id}">${emp.name}</option>`
                              )
                              .join("")}
                        </select>
                    </td>
                    <td><input type="text" name="labour[start_time][]" class="form-control start_time" placeholder="---" /></td>
                    <td><input type="text" name="labour[break_time][]" class="form-control break_time" placeholder="---" /></td>
                    <td><input type="text" name="labour[finish][]" class="form-control finish_time" placeholder="---" /></td>
                    <td><input type="text" readonly name="labour[hour][]" class="form-control total_time" placeholder="---" /></td>
                    <td>
                        <select name="labour[code][0][]" class="form-select select2" required>
                            <option value="">SELECT</option>
                            ${labourLeaveCode
                              .map(
                                (LCode) =>
                                  `<option value="${LCode.id}">${LCode.code}</option>`
                              )
                              .join("")}
                        </select>
                    </td>
                    <td><input type="text" name="labour[code_hour][0][1][]" class="form-control hours_per_code" placeholder="Type"></td>
                    <td><i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green"></i></td>
                    <td>
                        <div class="form-check">
                            <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input">
                            <label class="form-check-label">Company</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input">
                            <label class="form-check-label">Private</label>
                        </div>
                    </td>
                </tr>
            `);
    $(".select2").select2();
  });
});

$(document).ready(function () {
  let $dateInput = $("#diary_labour_hire_date");
  let $clearBtn = $("#clear_labour_hire_date");
  function generateEmployeeOptions() {
    let html = '<option value="">SELECT</option>';
    if (employees && employees.length > 0) {
      employees.forEach((emp) => {
        html += `<option value="${emp.id}">${emp.name}</option>`;
      });
    }
    return html;
  }

  function generateSupplierOptions() {
    let html = '<option value="">SELECT</option>';
    if (suppliers && suppliers.length > 0) {
      suppliers.forEach((sup) => {
        html += `<option value="${sup.id}">${sup.name}</option>`;
      });
    }
    return html;
  }

  function generateLeaveCodeOptions() {
    let html = '<option value="">SELECT</option>';
    if (labourLeaveCode && labourLeaveCode.length > 0) {
      labourLeaveCode.forEach((code) => {
        html += `<option value="${code.id}">${code.code}</option>`;
      });
    }
    return html;
  }

  $dateInput.on("input change", function () {
    if ($(this).val()) {
      $clearBtn.show();
    } else {
      $clearBtn.hide();
    }
  });

  $clearBtn.on("click", function () {
    $dateInput.val("");
    $clearBtn.hide();
    $("#notes").val("");
    $("table tbody").html(`
                <tr class="main-row" data-row-id="1">
                    <td>
                        <select name="labour[name][]" class="form-select employee_name select2" required>
                            ${generateEmployeeOptions()}
                        </select>
                        <div class="error text-danger"></div>
                    </td>
                    <td>
                        <select name="labour[supplier][]" class="form-select select2" required>
                            ${generateSupplierOptions()}
                        </select>
                        <div class="error text-danger"></div>
                    </td>
                    <td><input type="time" name="labour[start_time][]"  class="form-control start_time" placeholder="---" required></td>
                    <td><input type="text" name="labour[break_time][]" value="0.5" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control break_time" placeholder="---" required></td>
                    <td><input type="time" name="labour[finish][]"  class="form-control finish_time" placeholder="---" required></td>
                    <td><input type="text" name="labour[hour][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46" maxlength="5" class="form-control total_time" placeholder="---" required></td>
                    <td>
                        <select name="labour[code][0][]" class="form-select select2" required>
                            ${generateLeaveCodeOptions()}
                        </select>
                        <div class="error text-danger"></div>
                    </td>
                    <td>
                        <input type="text" name="labour[code_hour][0][1][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type" required>
                    </td>
                    <td>
                        <i class="fa-solid fa-circle-plus labour-hire-add_more" style="color:green; font-size:20px !important"></i>
                        <div class="error"></div>
                    </td>
                    <td>
                        <div class="form-check">
                            <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" id="labour_travel_1_0" data-group="1">
                            <label class="form-check-label" for="labour_travel_1_0">Company</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" id="labour_travel_1_1" data-group="1">
                            <label class="form-check-label" for="labour_travel_1_1">Private</label>
                        </div>
                    </td>
                </tr>
            `);
    $(".select2").select2();
  });
});

$(document).ready(function () {
  let $dateInput = $("#diary_dry_plant_date");
  function generateSupplierOptions(selectedId = null) {
    let html = '<option value="">SELECT</option>';
    suppliers.forEach((sup) => {
      let selected = selectedId == sup.id ? "selected" : "";
      html += `<option value="${sup.id}" ${selected}>${sup.name}</option>`;
    });
    return html;
  }

  function generateAssetOptions(selectedId = null) {
    let html = '<option value="">SELECT</option>';
    assets.forEach((asset) => {
      let selected = selectedId == asset.id ? "selected" : "";
      html += `<option value="${asset.id}" data-description="${
        asset.asset_name || ""
      }" ${selected}>${asset.asset_code}</option>`;
    });
    return html;
  }

  function generateLabourCodeOptions(selectedId = null) {
    let html = '<option value="">SELECT</option>';
    labourLeaveCode.forEach((code) => {
      let selected = selectedId == code.id ? "selected" : "";
      html += `<option value="${code.id}" ${selected}>${code.code}</option>`;
    });
    return html;
  }

  $dateInput.on("input change", function () {
    let $clearBtn = $(this).siblings("#clear_dry_plant_date");
    if ($(this).val()) {
      $clearBtn.show();
    } else {
      $clearBtn.hide();
    }
  });

  $(document).on("click", "#clear_dry_plant_date", function () {
    let $clearBtn = $(this);
    let $dateInput = $clearBtn.siblings("input#diary_dry_plant_date");
    $dateInput.val("");
    $clearBtn.hide();
    $("#notes").val("");
    $(".error-message, .error").remove();
    $("table tbody").html(`
                <tr class="main-row" data-row-id="1">
                    <td> <i class="fa fa-qrcode"></i> OR ENTER </td>
                    <td>
                        <select name="plant[supplier][]" class="form-select select2" required>
                            ${generateSupplierOptions()}
                        </select>
                    </td>
                    <td>
                        <select name="plant[asset][]" class="form-select asset-select select2" required>
                            ${generateAssetOptions()}
                        </select>
                    </td>
                    <td><input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" required /></td>
                    <td>
                        <select name="plant[type][]" class="form-control" required>
                            <option value="-1">Select Qty</option>
                            <option value="0">0</option>
                            <option value="0.25">0.25</option>
                            <option value="0.5">0.5</option>
                            <option value="0.75">0.75</option>
                            <option value="1">1</option>
                        </select>
                    </td>
                    <td>
                        <select name="plant[code][0][]" class="form-select select2" required>
                            ${generateLabourCodeOptions()}
                        </select>
                    </td>
                    <td>
                        <select name="plant[qty][0][1][]" class="form-control" required>
                            <option value="-1">Select Qty Per Code</option>
                            <option value="0">0</option>
                            <option value="0.25">0.25</option>
                            <option value="0.5">0.5</option>
                            <option value="0.75">0.75</option>
                            <option value="1">1</option>
                        </select>
                    </td>
                    <td>
                        <i class="fa-solid fa-circle-plus edit_more_plant_code" style="color:green; font-size:20px !important"></i>
                        <div class="error"></div>
                    </td>
                    <td>
                        <input type="file" name="plant[prestart][]" accept="application/msword, application/vnd.ms-excel, application/vnd-ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                    </td>
                </tr>
            `);
    $(".select2").select2();
  });
});

$(document).ready(function () {
  let $dateInput = $("#diary_subcontractor_date");
  let $clearBtn = $("#clear_subcontractor_date");
  let $tbody = $("table tbody");
  function generateOptions(array, selectedId) {
    let html = '<option value="">SELECT</option>';
    if (array && array.length > 0) {
      array.forEach((item) => {
        let selected = selectedId && item.id == selectedId ? "selected" : "";
        let display =
          item.name ||
          item.asset_code ||
          item.code ||
          item.unit_name ||
          item.business_name;
        html += `<option value="${item.id}" ${selected}>${display}</option>`;
      });
    }
    return html;
  }
  $dateInput.on("input change", function () {
    if ($(this).val()) {
      $clearBtn.show();
    } else {
      $clearBtn.hide();
    }
  });
  $clearBtn.on("click", function () {
    $dateInput.val("");
    $clearBtn.hide();
    $("#notes").val("");
    $tbody.empty();
    let index = 0;
    let emptyRow = `
                <tr class="main-row" data-row-id="${index}">
                    <td>
                        <select name="subcontractor[subcont][]" class="form-select select2" required>
                            ${generateOptions(businessNames)}
                        </select>
                    </td>
                    <td>
                        <select name="subcontractor[asset][]" class="form-select select2" required>
                            ${generateOptions(assets)}
                        </select>
                    </td>
                    <td>
                        <select name="subcontractor[work_type][]" class="form-select select2" required>
                            ${generateOptions(worksType)}
                        </select>
                    </td>
                    <td>
                        <select name="subcontractor[unit][]" class="form-select select2 select-units" required>
                            ${generateOptions(units)}
                        </select>
                    </td>
                    <td>
                        <select name="subcontractor[code][${index}][1][]" class="form-select select2" required>
                            ${generateOptions(labourLeaveCode)}
                        </select>
                    </td>
                    <td>
                        <input type="text" name="subcontractor[qty][${index}][1][]" value="" class="form-control" required />
                    </td>
                    <td>
                        <i class="fa-solid fa-circle-plus edit_more_subcontractor" style="color:green; font-size:20px"></i>
                    </td>
                    <td>
                        <input type="text" name="subcontractor[docket_number][]" value="" class="form-control" required />
                    </td>
                    <td>
                        <input type="file" name="subcontractor[docket][]" class="form-control docket" />
                    </td>
                </tr>
            `;
    $tbody.append(emptyRow);
    $(".select2").select2();
  });
});

$(document).ready(function () {
  let $dateInput = $("#diary_material_date");
  let $clearBtn = $("#clear_material_date");
  $dateInput.on("input change", function () {
    if ($(this).val()) {
      $clearBtn.show();
    } else {
      $clearBtn.hide();
    }
  });
  $clearBtn.on("click", function () {
    $dateInput.val("");
    $clearBtn.hide();
    $("#notes").val("");
    let supplierOptions = '<option value="">SELECT</option>';
    $.each(suppliers, function (i, supplier) {
      supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
    });

    let categoryOptions = '<option value="">SELECT</option>';
    $.each(productCategories, function (i, category) {
      categoryOptions += `<option value="${category.id}">${category.name}</option>`;
    });

    let productOptions = '<option value="">SELECT</option>';
    $.each(products, function (i, product) {
      productOptions += `<option value="${product.id}">${product.name}</option>`;
    });

    let unitOptions = '<option value="">SELECT</option>';
    $.each(units, function (i, unit) {
      unitOptions += `<option value="${unit.id}">${unit.name}</option>`;
    });

    let codeOptions = '<option value="">SELECT</option>';
    $.each(labourLeaveCode, function (i, code) {
      codeOptions += `<option value="${code.id}">${code.code_name}</option>`;
    });
    $("table tbody").html(`
                <tr class="main-row" data-row-id="0">
                    <td><select name="material[supplier][]" class="form-select select2" required>${supplierOptions}</select></td>
                    <td><select name="material[category][]" class="form-select select2" required>${categoryOptions}</select></td>
                    <td><select name="material[product][]" class="form-select select2" required>${productOptions}</select></td>
                    <td><select name="material[unit][]" class="form-select select2" required>${unitOptions}</select></td>
                    <td><input type="text" name="material[qty][0][1][]" value="" class="form-control" required /></td>
                    <td><select name="material[code][0][]" class="form-select select2" required>${codeOptions}</select></td>
                    <td><i class="fa-solid fa-circle-plus edit_more_material_code" style="color:green; font-size:20px !important"></i></td>
                    <td><input type="text" name="material[docket_number][]" value="" class="form-control" required /></td>
                    <td>
                        <input type="file" name="material[docket][]" class="form-control docket" />
                    </td>
                    <td>
                        <input type="checkbox" name="material[confirm_qty][]" value="2" id="confirm_qty_0"/>
                        <label for="confirm_qty_0" class="form-label"> </label>
                    </td>
                    <td>
                        <input type="checkbox" name="material[confirm_quality][]" value="2" id="confirm_quality_0" />
                        <label for="confirm_quality_0" class="form-label"> </label>
                    </td>
                </tr>
            `);
    $(".select2").select2();
  });
});

$(document).ready(function () {
  $("form").on("submit", function (e) {
    let isValid = true;

    $(this)
      .find("select[required]")
      .each(function () {
        let $select = $(this);
        let $error = $select.closest("td").find(".error-message");

        if (!$select.val()) {
          isValid = false;
          $error.show();
        } else {
          $error.hide();
        }
      });

    if (!isValid) {
      e.preventDefault();
    }
  });
  $(document).on("change", "select[required]", function () {
    let $error = $(this).closest("td").find(".error-message");
    if ($(this).val()) {
      $error.hide();
    }
  });
});

$("#diary_labour_neo_date").change(function () {
  let selectedDate = $(".diary_labour_date").val();

  $.ajax({
    url: getLabourNeoLatestRecordRoute,
    type: "GET",
    data: { dairy_date: selectedDate },
    dataType: "json",
    success: function (data) {
      $(".error-message").remove();
      $("table tbody").empty();
      if (data.length > 0) {
        data.forEach(function (diarylabour, index) {
          let selectedEmployeeId = diarylabour.employee_id;
          let selectedLabourCodeId = diarylabour.hourcode?.length
            ? diarylabour.hourcode[0].code_id
            : null;
          let employeeOptions = '<option value="">SELECT</option>';
          $.each(employees, function (i, employee) {
            let selected = employee.id == selectedEmployeeId ? "selected" : "";
            employeeOptions += `<option value="${employee.id}" ${selected}>${employee.name}</option>`;
          });
          let labourCodeOptions = '<option value="">SELECT</option>';
          $.each(labourLeaveCode, function (i, LCode) {
            let selected = LCode.id == selectedLabourCodeId ? "selected" : "";
            labourCodeOptions += `<option value="${LCode.id}" ${selected}>${LCode.code}</option>`;
          });

          // FIXED: Proper row ID starting from 1
          let rowId = index + 1;

          let newRow = `
                            <tr class="main-row" data-row-id="${rowId}">
                                <td>
                                    <select name="labour[name][]" class="form-select employee_name select2" required>
                                        ${employeeOptions}
                                    </select>
                                </td>
                                <td><input type="time" name="labour[start_time][]" value="${
                                  diarylabour.start_time
                                }" required class="form-control start_time" placeholder="---" /></td>
                                <td><input type="text" name="labour[break_time][]" value="${
                                  diarylabour.break_time
                                    ? parseFloat(
                                        diarylabour.break_time
                                      ).toFixed(1)
                                    : 0.5
                                }" required class="form-control break_time" placeholder="---"></td>
                                <td><input type="time" name="labour[finish][]" value="${
                                  diarylabour.finish
                                }" required class="form-control finish_time" placeholder="---"></td>
                                <td><input type="text" readonly name="labour[hour][]" value="${
                                  diarylabour.hour
                                }" required class="form-control total_time" placeholder="---"></td>
                                <td>
                                    <select name="labour[code][${index}][]" class="form-select select2" required>
                                        ${labourCodeOptions}
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="labour[code_hour][${index}][1][]" value="${
            diarylabour.hourcode?.length ? diarylabour.hourcode[0].hour : ""
          }" required class="form-control hours_per_code" placeholder="Type">
                                </td>
                                <td>
                                    <i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green"></i>
                                    <div class="error"></div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input type="checkbox" name="labour[travel][${rowId}][]" value="1" class="form-check-input" id="labour_travel_${rowId}_0" data-group="${rowId}" ${
            diarylabour.travel == 1 ? "checked" : ""
          }>
                                        <label class="form-check-label" for="labour_travel_${rowId}_0">Company</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" name="labour[travel][${rowId}][]" value="2" class="form-check-input" id="labour_travel_${rowId}_1" data-group="${rowId}" ${
            diarylabour.travel == 2 ? "checked" : ""
          }>
                                        <label class="form-check-label" for="labour_travel_${rowId}_1">Private</label>
                                    </div>
                                </td>
                                ${
                                  index !== 0
                                    ? `<td><i class="fa fa-trash-alt"></i></td>`
                                    : ""
                                }
                            </tr>
                        `;
          $("table tbody").append(newRow);
          if (diarylabour.hourcode.length > 1) {
            diarylabour.hourcode.slice(1).forEach(function (hourcodeItem) {
              let extraRow = `
                                    <tr class="extra-code-row" data-row-id="${rowId}">
                                        <td colspan="5"></td>
                                        <td>
                                            <select name="labour[code][${index}][]" class="form-select select2" required>
                                                ${labourLeaveCode
                                                  .map(
                                                    (LCode) =>
                                                      `<option value="${
                                                        LCode.id
                                                      }" ${
                                                        LCode.id ==
                                                        hourcodeItem.code_id
                                                          ? "selected"
                                                          : ""
                                                      }>${LCode.code}</option>`
                                                  )
                                                  .join("")}
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="labour[code_hour][${index}][1][]" value="${
                hourcodeItem.hour
              }" required class="form-control hours_per_code" placeholder="Type">
                                        </td>
                                        <td>
                                            <i class="fa-solid fa-circle-minus remove-extra-row-btn" style="color:red"></i>
                                        </td>
                                    </tr>
                                `;
              $("table tbody").append(extraRow);
            });
          }
        });
        $("#notes").val(data[0].notes || "");
        $(".select2").select2();
      } else {
        let employeeOptions = '<option value="">SELECT</option>';
        $.each(employees, function (i, employee) {
          employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
        });

        let labourCodeOptions = '<option value="">SELECT</option>';
        $.each(labourLeaveCode, function (i, LCode) {
          labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
        });

        let emptyRow = `
                        <tr class="main-row" data-row-id="1">
                            <td>
                                <select name="labour[name][]" class="form-select employee_name select2" required>
                                    ${employeeOptions}
                                </select>
                            </td>
                            <td><input type="time" name="labour[start_time][]" value="" required class="form-control start_time" placeholder="---" /></td>
                            <td><input type="text" name="labour[break_time][]" value="0.5" required class="form-control break_time" placeholder="---"></td>
                            <td><input type="time" name="labour[finish][]" value="" required class="form-control finish_time" placeholder="---"></td>
                            <td><input type="text" readonly name="labour[hour][]" value="" required class="form-control total_time" placeholder="---"></td>
                            <td>
                                <select name="labour[code][0][]" class="form-select select2" required>
                                    ${labourCodeOptions}
                                </select>
                            </td>
                            <td><input type="text" name="labour[code_hour][0][1][]" value="" required class="form-control hours_per_code" placeholder="Type"></td>
                            <td><i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green"></i><div class="error"></div></td>
                            <td>
                                <div class="form-check">
                                    <input type="checkbox" name="labour[travel][1][]" value="1" class="form-check-input" id="labour_travel_1_0" data-group="1">
                                    <label class="form-check-label" for="labour_travel_1_0">Company</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="labour[travel][1][]" value="2" class="form-check-input" id="labour_travel_1_1" data-group="1">
                                    <label class="form-check-label" for="labour_travel_1_1">Private</label>
                                </div>
                            </td>
                        </tr>
                    `;
        $("table tbody").append(emptyRow);
        $("#notes").val("");
        showError("No data available for the selected date. Try another date!");
        $(".select2").select2();
      }
    },
    error: function (xhr, status, error) {
      console.error("AJAX Error:", error);
      $("table tbody").empty();
      $("#notes").val("");
      showError1("Please select a date to proceed.");
    },
  });
});

// old
// $("#diary_labour_hire_date").change(function () {
//   let selectedDate = $(".diary_labour_date").val();
//   $("table tbody").empty();
//   $("#notes").val("");
//   $(".error-message, .error").remove();

//   if (!selectedDate) {
//     showError1("Please select a date to proceed.");
//     return;
//   }
//   $.ajax({
//     url: getLabourHireLatestRecordRoute,
//     type: "GET",
//     data: { dairy_date: selectedDate },
//     dataType: "json",
//     success: function (data) {
//       if (data.length > 0) {
//         data.forEach(function (diarylabourHire, index) {
//           let selectedEmployeeId = diarylabourHire.employee_id;
//           let selectedSupplierId = diarylabourHire.supplier_id;
//           let selectedLabourCodeId = diarylabourHire.hourcode?.length
//             ? diarylabourHire.hourcode[0].code_id
//             : null;
//           let employeeOptions = '<option value="">SELECT</option>';
//           $.each(employees, function (i, employee) {
//             let selected = employee.id == selectedEmployeeId ? "selected" : "";
//             employeeOptions += `<option value="${employee.id}" ${selected}>${employee.name}</option>`;
//           });
//           let supplierOptions = '<option value="">SELECT</option>';
//           $.each(suppliers, function (i, supplier) {
//             let selected = supplier.id == selectedSupplierId ? "selected" : "";
//             supplierOptions += `<option value="${supplier.id}" ${selected}>${supplier.name}</option>`;
//           });
//           let labourCodeOptions = '<option value="">SELECT</option>';
//           $.each(labourLeaveCode, function (i, LCode) {
//             let selected = LCode.id == selectedLabourCodeId ? "selected" : "";
//             labourCodeOptions += `<option value="${LCode.id}" ${selected}>${LCode.code}</option>`;
//           });
//           let newRow = `
//                             <tr class="main-row" data-row-id="${index + 1}">
//                                 <td>
//                                     <select name="labour[name][]" class="form-select employee_name select2" required>
//                                         ${employeeOptions}
//                                     </select>
//                                 </td>
//                                 <td>
//                                     <select name="labour[supplier][]" class="form-select select2" required>
//                                         ${supplierOptions}
//                                     </select>
//                                 </td>
//                                 <td><input type="time" name="labour[start_time][]" value="${
//                                   diarylabourHire.start_time || ""
//                                 }" required class="form-control start_time" placeholder="---"></td>
//                                 <td><input type="text" name="labour[break_time][]" value="${
//                                   diarylabourHire.break_time
//                                     ? parseFloat(
//                                         diarylabourHire.break_time
//                                       ).toFixed(1)
//                                     : 0.5
//                                 }" required class="form-control break_time" placeholder="---"></td>
//                                 <td><input type="time" name="labour[finish][]" value="${
//                                   diarylabourHire.finish || ""
//                                 }" required class="form-control finish_time" placeholder="---"></td>
//                                 <td><input type="text" readonly name="labour[hour][]" value="${
//                                   diarylabourHire.hour || ""
//                                 }" required class="form-control total_time" placeholder="---"></td>
//                                 <td>
//                                     <select name="labour[code][${index}][]" class="form-select select2" required>
//                                         ${labourCodeOptions}
//                                     </select>
//                                 </td>
//                                 <td>
//                                     <input type="text" name="labour[code_hour][${index}][1][]" value="${
//             diarylabourHire.hourcode?.length
//               ? diarylabourHire.hourcode[0].hour
//               : ""
//           }" required class="form-control hours_per_code" placeholder="Type">
//                                 </td>
//                                 <td>
//                                     <i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green; font-size:20px !important"></i>
//                                     <div class="error"></div>
//                                 </td>
//                                 <td>
//                                     <div class="form-check">
//                                         <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" ${
//                                           diarylabourHire.travel == 1
//                                             ? "checked"
//                                             : ""
//                                         }>
//                                         <label class="form-check-label">Company</label>
//                                     </div>
//                                     <div class="form-check">
//                                         <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" ${
//                                           diarylabourHire.travel == 2
//                                             ? "checked"
//                                             : ""
//                                         }>
//                                         <label class="form-check-label">Private</label>
//                                     </div>
//                                 </td>
//                                 ${
//                                   index !== 0
//                                     ? `<td><i class="fa fa-trash-alt remove-row"></i></td>`
//                                     : ""
//                                 }
//                             </tr>
//                         `;
//           $("table tbody").append(newRow);
//           if (diarylabourHire.hourcode.length > 1) {
//             diarylabourHire.hourcode.slice(1).forEach(function (hourcodeItem) {
//               let extraRow = `
//                                     <tr class="extra-code-row" data-row-id="${
//                                       index + 1
//                                     }">
//                                         <td colspan="6"></td>
//                                         <td>
//                                             <select name="labour[code][${index}][]" class="form-select select2" required>
//                                                 ${labourLeaveCode
//                                                   .map(
//                                                     (LCode) =>
//                                                       `<option value="${
//                                                         LCode.id
//                                                       }" ${
//                                                         LCode.id ==
//                                                         hourcodeItem.code_id
//                                                           ? "selected"
//                                                           : ""
//                                                       }>${LCode.code}</option>`
//                                                   )
//                                                   .join("")}
//                                             </select>
//                                         </td>
//                                         <td>
//                                             <input type="text" name="labour[code_hour][${index}][1][]" value="${
//                 hourcodeItem.hour
//               }" required class="form-control hours_per_code" placeholder="Type">
//                                         </td>
//                                         <td>
//                                             <i class="fa-solid fa-circle-minus remove-extra-row-btn" style="color:red"></i>
//                                         </td>
//                                     </tr>
//                                 `;
//               $("table tbody").append(extraRow);
//             });
//           }
//         });
//         $("#notes").val(data[0].notes || "");
//         $(".select2").select2();
//       } else {
//         let employeeOptions = '<option value="">SELECT</option>';
//         $.each(employees, function (i, employee) {
//           employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
//         });

//         let supplierOptions = '<option value="">SELECT</option>';
//         $.each(suppliers, function (i, supplier) {
//           supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
//         });

//         let labourCodeOptions = '<option value="">SELECT</option>';
//         $.each(labourLeaveCode, function (i, LCode) {
//           labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
//         });

//         let emptyRow = `
//                         <tr class="main-row" data-row-id="1">
//                             <td>
//                                 <select name="labour[name][]" class="form-select employee_name select2" required>
//                                     ${employeeOptions}
//                                 </select>
//                             </td>
//                             <td>
//                                 <select name="labour[supplier][]" class="form-select select2" required>
//                                     ${supplierOptions}
//                                 </select>
//                             </td>
//                             <td><input type="time" name="labour[start_time][]" value="" required class="form-control start_time" placeholder="---"></td>
//                             <td><input type="text" name="labour[break_time][]" value="0.5" required class="form-control break_time" placeholder="---"></td>
//                             <td><input type="time" name="labour[finish][]" value="" required class="form-control finish_time" placeholder="---"></td>
//                             <td><input type="text" readonly name="labour[hour][]" value="" required class="form-control total_time" placeholder="---"></td>
//                             <td>
//                                 <select name="labour[code][0][]" class="form-select select2" required>
//                                     ${labourCodeOptions}
//                                 </select>
//                             </td>
//                             <td>
//                                 <input type="text" name="labour[code_hour][0][1][]" value="" required class="form-control hours_per_code" placeholder="Type">
//                             </td>
//                             <td>
//                                 <i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green; font-size:20px !important"></i>
//                                 <div class="error"></div>
//                             </td>
//                             <td>
//                                 <div class="form-check">
//                                     <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input">
//                                     <label class="form-check-label">Company</label>
//                                 </div>
//                                 <div class="form-check">
//                                     <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input">
//                                     <label class="form-check-label">Private</label>
//                                 </div>
//                             </td>
//                         </tr>
//                     `;
//         $("table tbody").append(emptyRow);
//         $("#notes").val("");
//         showError("No data available for the selected date. Try another date!");
//         $(".select2").select2();
//       }
//     },
//     error: function (xhr, status, error) {
//       console.error("AJAX Error:", error);
//       $("table tbody").empty();
//       $("#notes").val("");
//       showError1("Please select a date to proceed.");
//     },
//   });
// });

// new
$("#diary_labour_hire_date").change(function () {
  let selectedDate = $(".diary_labour_date").val();
  $("table tbody").empty();
  $("#notes").val("");
  $(".error-message, .error").remove();

  if (!selectedDate) {
    showError1("Please select a date to proceed.");
    return;
  }
  $.ajax({
    url: getLabourHireLatestRecordRoute,
    type: "GET",
    data: { dairy_date: selectedDate },
    dataType: "json",
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (diarylabourHire, index) {
          let selectedEmployeeId = diarylabourHire.employee_id;
          let selectedSupplierId = diarylabourHire.supplier_id;
          let selectedLabourCodeId = diarylabourHire.hourcode?.length
            ? diarylabourHire.hourcode[0].code_id
            : null;

          // FIXED: Proper row ID
          let rowId = index + 1;

          let employeeOptions = '<option value="">SELECT</option>';
          $.each(employees, function (i, employee) {
            let selected = employee.id == selectedEmployeeId ? "selected" : "";
            employeeOptions += `<option value="${employee.id}" ${selected}>${employee.name}</option>`;
          });
          let supplierOptions = '<option value="">SELECT</option>';
          $.each(suppliers, function (i, supplier) {
            let selected = supplier.id == selectedSupplierId ? "selected" : "";
            supplierOptions += `<option value="${supplier.id}" ${selected}>${supplier.name}</option>`;
          });
          let labourCodeOptions = '<option value="">SELECT</option>';
          $.each(labourLeaveCode, function (i, LCode) {
            let selected = LCode.id == selectedLabourCodeId ? "selected" : "";
            labourCodeOptions += `<option value="${LCode.id}" ${selected}>${LCode.code}</option>`;
          });
          let newRow = `
                            <tr class="main-row" data-row-id="${rowId}">
                                <td>
                                    <select name="labour[name][]" class="form-select employee_name select2" required>
                                        ${employeeOptions}
                                    </select>
                                </td>
                                <td>
                                    <select name="labour[supplier][]" class="form-select select2" required>
                                        ${supplierOptions}
                                    </select>
                                </td>
                                <td><input type="time" name="labour[start_time][]" value="${
                                  diarylabourHire.start_time || ""
                                }" required class="form-control start_time" placeholder="---"></td>
                                <td><input type="text" name="labour[break_time][]" value="${
                                  diarylabourHire.break_time
                                    ? parseFloat(
                                        diarylabourHire.break_time
                                      ).toFixed(1)
                                    : 0.5
                                }" required class="form-control break_time" placeholder="---"></td>
                                <td><input type="time" name="labour[finish][]" value="${
                                  diarylabourHire.finish || ""
                                }" required class="form-control finish_time" placeholder="---"></td>
                                <td><input type="text" readonly name="labour[hour][]" value="${
                                  diarylabourHire.hour || ""
                                }" required class="form-control total_time" placeholder="---"></td>
                                <td>
                                    <select name="labour[code][${index}][]" class="form-select select2" required>
                                        ${labourCodeOptions}
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="labour[code_hour][${index}][1][]" value="${
            diarylabourHire.hourcode?.length
              ? diarylabourHire.hourcode[0].hour
              : ""
          }" required class="form-control hours_per_code" placeholder="Type">
                                </td>
                                <td>
                                    <i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green; font-size:20px !important"></i>
                                    <div class="error"></div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input type="checkbox" name="labour[travel][${rowId}][]" value="1" class="form-check-input" id="labour_travel_hire_${rowId}_0" data-group="${rowId}" ${
            diarylabourHire.travel == 1 ? "checked" : ""
          }>
                                        <label class="form-check-label" for="labour_travel_hire_${rowId}_0">Company</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" name="labour[travel][${rowId}][]" value="2" class="form-check-input" id="labour_travel_hire_${rowId}_1" data-group="${rowId}" ${
            diarylabourHire.travel == 2 ? "checked" : ""
          }>
                                        <label class="form-check-label" for="labour_travel_hire_${rowId}_1">Private</label>
                                    </div>
                                </td>
                                ${
                                  index !== 0
                                    ? `<td><i class="fa fa-trash-alt remove-row"></i></td>`
                                    : ""
                                }
                            </tr>
                        `;
          $("table tbody").append(newRow);
          if (diarylabourHire.hourcode.length > 1) {
            diarylabourHire.hourcode.slice(1).forEach(function (hourcodeItem) {
              let extraRow = `
                                    <tr class="extra-code-row" data-row-id="${rowId}">
                                        <td colspan="6"></td>
                                        <td>
                                            <select name="labour[code][${index}][]" class="form-select select2" required>
                                                ${labourLeaveCode
                                                  .map(
                                                    (LCode) =>
                                                      `<option value="${
                                                        LCode.id
                                                      }" ${
                                                        LCode.id ==
                                                        hourcodeItem.code_id
                                                          ? "selected"
                                                          : ""
                                                      }>${LCode.code}</option>`
                                                  )
                                                  .join("")}
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="labour[code_hour][${index}][1][]" value="${
                hourcodeItem.hour
              }" required class="form-control hours_per_code" placeholder="Type">
                                        </td>
                                        <td>
                                            <i class="fa-solid fa-circle-minus remove-extra-row-btn" style="color:red"></i>
                                        </td>
                                    </tr>
                                `;
              $("table tbody").append(extraRow);
            });
          }
        });
        $("#notes").val(data[0].notes || "");
        $(".select2").select2();
      } else {
        let employeeOptions = '<option value="">SELECT</option>';
        $.each(employees, function (i, employee) {
          employeeOptions += `<option value="${employee.id}">${employee.name}</option>`;
        });

        let supplierOptions = '<option value="">SELECT</option>';
        $.each(suppliers, function (i, supplier) {
          supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
        });

        let labourCodeOptions = '<option value="">SELECT</option>';
        $.each(labourLeaveCode, function (i, LCode) {
          labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
        });

        let emptyRow = `
                        <tr class="main-row" data-row-id="1">
                            <td>
                                <select name="labour[name][]" class="form-select employee_name select2" required>
                                    ${employeeOptions}
                                </select>
                            </td>
                            <td>
                                <select name="labour[supplier][]" class="form-select select2" required>
                                    ${supplierOptions}
                                </select>
                            </td>
                            <td><input type="time" name="labour[start_time][]" value="" required class="form-control start_time" placeholder="---"></td>
                            <td><input type="text" name="labour[break_time][]" value="0.5" required class="form-control break_time" placeholder="---"></td>
                            <td><input type="time" name="labour[finish][]" value="" required class="form-control finish_time" placeholder="---"></td>
                            <td><input type="text" readonly name="labour[hour][]" value="" required class="form-control total_time" placeholder="---"></td>
                            <td>
                                <select name="labour[code][0][]" class="form-select select2" required>
                                    ${labourCodeOptions}
                                </select>
                            </td>
                            <td>
                                <input type="text" name="labour[code_hour][0][1][]" value="" required class="form-control hours_per_code" placeholder="Type">
                            </td>
                            <td>
                                <i class="fa-solid fa-circle-plus editCodeHoursBtn" style="color:green; font-size:20px !important"></i>
                                <div class="error"></div>
                            </td>
                            <td>
                                <div class="form-check">
                                    <input type="checkbox" name="labour[travel][1][]" value="1" class="form-check-input" id="labour_travel_hire_1_0" data-group="1">
                                    <label class="form-check-label" for="labour_travel_hire_1_0">Company</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="labour[travel][1][]" value="2" class="form-check-input" id="labour_travel_hire_1_1" data-group="1">
                                    <label class="form-check-label" for="labour_travel_hire_1_1">Private</label>
                                </div>
                            </td>
                        </tr>
                    `;
        $("table tbody").append(emptyRow);
        $("#notes").val("");
        showError("No data available for the selected date. Try another date!");
        $(".select2").select2();
      }
    },
    error: function (xhr, status, error) {
      console.error("AJAX Error:", error);
      $("table tbody").empty();
      $("#notes").val("");
      showError1("Please select a date to proceed.");
    },
  });
});

$("#diary_dry_plant_date").change(function () {
  let selectedDate = $(".diary_labour_date").val();
  $.ajax({
    url: getDryPlantLatestRecordRoute,
    type: "GET",
    data: { dairy_date: selectedDate },
    dataType: "json",
    success: function (data) {
      $(".error-message").remove();
      $("table tbody").empty();
      if (data.length > 0) {
        data.forEach(function (diaryplant, index) {
          let supplierOptions = '<option value="">SELECT</option>';
          $.each(suppliers, function (i, supplier) {
            let selected =
              supplier.id == diaryplant.supplier_id ? "selected" : "";
            supplierOptions += `<option value="${supplier.id}" ${selected}>${supplier.name}</option>`;
          });
          let assetOptions = '<option value="">SELECT</option>';
          $.each(assets, function (i, asset) {
            let selected = asset.id == diaryplant.asset_id ? "selected" : "";
            assetOptions += `<option value="${asset.id}" data-description="${
              asset.asset_name || ""
            }" ${selected}>${asset.asset_code}</option>`;
          });
          let selectedLabourCodeId = diaryplant.hourqty?.length
            ? diaryplant.hourqty[0].code_id
            : null;
          let labourCodeOptions = '<option value="">SELECT</option>';
          $.each(labourLeaveCode, function (i, LCode) {
            let selected = LCode.id == selectedLabourCodeId ? "selected" : "";
            labourCodeOptions += `<option value="${LCode.id}" ${selected}>${LCode.code}</option>`;
          });
          let newRow = `
                            <tr class="main-row" data-row-id="${index + 1}">
                                <td><i class="fa fa-qrcode"></i> OR ENTER </td>
                                <td>
                                    <select name="plant[supplier][]" class="form-select select2" required>
                                        ${supplierOptions}
                                    </select>
                                </td>
                                <td>
                                    <select name="plant[asset][]" class="form-select asset-select select2" required>
                                        ${assetOptions}
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" value="${
                                      diaryplant.description
                                    }" required />
                                </td>
                                <td>
                                    <select name="plant[type][]" class="form-control" required>
                                        <option value="-1" ${
                                          diaryplant?.qty == -1
                                            ? "selected"
                                            : ""
                                        }>Select Qty</option>
                                        <option value="0" ${
                                          diaryplant?.qty == 0 ? "selected" : ""
                                        }>0</option>
                                        <option value="0.25" ${
                                          diaryplant?.qty == 0.25
                                            ? "selected"
                                            : ""
                                        }>0.25</option>
                                        <option value="0.5" ${
                                          diaryplant?.qty == 0.5
                                            ? "selected"
                                            : ""
                                        }>0.5</option>
                                        <option value="0.75" ${
                                          diaryplant?.qty == 0.75
                                            ? "selected"
                                            : ""
                                        }>0.75</option>
                                        <option value="1" ${
                                          diaryplant?.qty == 1 ? "selected" : ""
                                        }>1</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="plant[code][${index}][]" class="form-select select2" required>
                                        ${labourCodeOptions}
                                    </select>
                                </td>
                                <td>
                                    <select name="plant[qty][${index}][1][]" class="form-control" required>
                                        <option value="-1" ${
                                          diaryplant?.hourqty?.[0]?.qty == -1
                                            ? "selected"
                                            : ""
                                        }>Select Qty Per Code</option>
                                        <option value="0" ${
                                          diaryplant?.hourqty?.[0]?.qty == 0
                                            ? "selected"
                                            : ""
                                        }>0</option>
                                        <option value="0.25" ${
                                          diaryplant?.hourqty?.[0]?.qty == 0.25
                                            ? "selected"
                                            : ""
                                        }>0.25</option>
                                        <option value="0.5" ${
                                          diaryplant?.hourqty?.[0]?.qty == 0.5
                                            ? "selected"
                                            : ""
                                        }>0.5</option>
                                        <option value="0.75" ${
                                          diaryplant?.hourqty?.[0]?.qty == 0.75
                                            ? "selected"
                                            : ""
                                        }>0.75</option>
                                        <option value="1" ${
                                          diaryplant?.hourqty?.[0]?.qty == 1
                                            ? "selected"
                                            : ""
                                        }>1</option>
                                    </select>
                                </td>
                                <td>
                                    <i class="fa-solid fa-circle-plus edit_more_plant_code" style="color:green; font-size:20px !important"></i>
                                    <div class="error"></div>
                                </td>
                                <td>
                                    ${
                                      diaryplant?.prestart
                                        ? `<a href="/storage/diary/plant/prestart/${diaryplant.prestart}" target="_blank" style="text-decoration:none;">📂 View Existing File</a>`
                                        : ""
                                    }
                                    <input type="file" name="plant[prestart][]" value="${
                                      diaryplant.prestart || ""
                                    }" accept="application/msword, application/vnd.ms-excel, application/vnd-ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                </td>
                                ${
                                  index !== 0
                                    ? `<td><i class="fa fa-trash-alt"></i></td>`
                                    : ""
                                }
                            </tr>
                        `;
          $("table tbody").append(newRow);
          if (diaryplant.hourqty.length > 1) {
            diaryplant.hourqty.slice(1).forEach(function (hourcodeItem) {
              let extraRow = `
                                    <tr class="extra-code-row" data-row-id="${
                                      index + 1
                                    }">
                                        <td colspan="5"></td>
                                        <td>
                                            <select name="plant[code][${index}][]" class="form-select select2" required>
                                                ${labourLeaveCode
                                                  .map(
                                                    (LCode) =>
                                                      `<option value="${
                                                        LCode.id
                                                      }" ${
                                                        LCode.id ==
                                                        hourcodeItem.code_id
                                                          ? "selected"
                                                          : ""
                                                      }>${LCode.code}</option>`
                                                  )
                                                  .join("")}
                                            </select>
                                        </td>
                                        <td>
                                            <select name="plant[qty][${index}][1][]" class="form-control" required>
                                                <option value="-1" ${
                                                  hourcodeItem.qty == -1
                                                    ? "selected"
                                                    : ""
                                                }>Select Qty Per Code</option>
                                                <option value="0" ${
                                                  hourcodeItem.qty == 0
                                                    ? "selected"
                                                    : ""
                                                }>0</option>
                                                <option value="0.25" ${
                                                  hourcodeItem.qty == 0.25
                                                    ? "selected"
                                                    : ""
                                                }>0.25</option>
                                                <option value="0.5" ${
                                                  hourcodeItem.qty == 0.5
                                                    ? "selected"
                                                    : ""
                                                }>0.5</option>
                                                <option value="0.75" ${
                                                  hourcodeItem.qty == 0.75
                                                    ? "selected"
                                                    : ""
                                                }>0.75</option>
                                                <option value="1" ${
                                                  hourcodeItem.qty == 1
                                                    ? "selected"
                                                    : ""
                                                }>1</option>
                                            </select>
                                        </td>
                                        <td>
                                            <i class="fa-solid fa-circle-minus remove-extra-row-btn" style="color:red"></i>
                                        </td>
                                    </tr>
                                `;
              $("table tbody").append(extraRow);
            });
          }
        });
        $("#notes").val(data[0].notes || "");
        $(".select2").select2();
      } else {
        let supplierOptions = '<option value="">SELECT</option>';
        $.each(suppliers, function (i, supplier) {
          supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
        });
        let assetOptions = '<option value="">SELECT</option>';
        $.each(assets, function (i, asset) {
          assetOptions += `<option value="${asset.id}" data-description="${
            asset.asset_name || ""
          }">${asset.asset_code}</option>`;
        });
        let labourCodeOptions = '<option value="">SELECT</option>';
        $.each(labourLeaveCode, function (i, LCode) {
          labourCodeOptions += `<option value="${LCode.id}">${LCode.code}</option>`;
        });
        let emptyRow = `
                        <tr class="main-row" data-row-id="1">
                            <td><i class="fa fa-qrcode"></i> OR ENTER </td>
                            <td>
                                <select name="plant[supplier][]" class="form-select select2" required>
                                    ${supplierOptions}
                                </select>
                            </td>
                            <td>
                                <select name="plant[asset][]" class="form-select asset-select select2" required>
                                    ${assetOptions}
                                </select>
                            </td>
                            <td><input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" required /></td>
                            <td>
                                <select name="plant[type][]" class="form-control" required>
                                    <option value="-1">Select Qty</option>
                                    <option value="0">0</option>
                                    <option value="0.25">0.25</option>
                                    <option value="0.5">0.5</option>
                                    <option value="0.75">0.75</option>
                                    <option value="1">1</option>
                                </select>
                            </td>
                            <td>
                                <select name="plant[code][0][]" class="form-select select2" required>
                                    ${labourCodeOptions}
                                </select>
                            </td>
                            <td>
                                <select name="plant[qty][0][1][]" class="form-control" required>
                                    <option value="-1">Select Qty Per Code</option>
                                    <option value="0">0</option>
                                    <option value="0.25">0.25</option>
                                    <option value="0.5">0.5</option>
                                    <option value="0.75">0.75</option>
                                    <option value="1">1</option>
                                </select>
                            </td>
                            <td>
                                <i class="fa-solid fa-circle-plus edit_more_plant_code" style="color:green; font-size:20px !important"></i>
                                <div class="error"></div>
                            </td>
                            <td>
                                <input type="file" name="plant[prestart][]" accept="application/msword, application/vnd.ms-excel, application/vnd-ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                            </td>
                        </tr>
                    `;
        $("table tbody").append(emptyRow);
        $("#notes").val("");
        $(".select2").select2();
        showError("No data available for the selected date. Try another date!");
      }
    },
    error: function (xhr, status, error) {
      console.error("AJAX Error:", error);
      $("table tbody").empty();
      $("#notes").val("");
      showError1("Please select a date to proceed.");
    },
  });
});

$("#diary_material_date").change(function () {
  let selectedDate = $(".diary_labour_date").val();
  $.ajax({
    url: getMaterialLatestRecordRoute,
    type: "GET",
    data: { dairy_date: selectedDate },
    dataType: "json",
    success: function (data) {
      $(".error-message").remove();
      if (data.length > 0) {
        $("#material_labour_table tbody").empty();
        data.forEach(function (diarymaterial, index) {
          let selectedSupplierId = diarymaterial.supplier_id;
          let selectedCategoryId = diarymaterial.category_id;
          let selectedProductId = diarymaterial.product_id;
          let selectedUnitId = diarymaterial.unit;
          let selectedCodeId = diarymaterial.codeqty?.length
            ? diarymaterial.codeqty[0].code_id
            : null;
          let supplierOptions = '<option value="">SELECT</option>';
          $.each(suppliers, function (i, supplier) {
            let selected = supplier.id == selectedSupplierId ? "selected" : "";
            supplierOptions += `<option value="${supplier.id}" ${selected}>${supplier.name}</option>`;
          });

          let categoryOptions = '<option value="">SELECT</option>';
          $.each(productCategories, function (i, category) {
            let selected = category.id == selectedCategoryId ? "selected" : "";
            categoryOptions += `<option value="${category.id}" ${selected}>${category.name}</option>`;
          });

          let productOptions = '<option value="">SELECT</option>';
          $.each(products, function (i, product) {
            let selected = product.id == selectedProductId ? "selected" : "";
            productOptions += `<option value="${product.id}" ${selected}>${product.name}</option>`;
          });

          let unitOptions = '<option value="">SELECT</option>';
          $.each(units, function (i, unit) {
            let selected = unit.id == selectedUnitId ? "selected" : "";
            unitOptions += `<option value="${unit.id}" ${selected}>${unit.name}</option>`;
          });

          let codeOptions = '<option value="">SELECT</option>';
          $.each(labourLeaveCode, function (i, code) {
            let selected = code.id == selectedCodeId ? "selected" : "";
            codeOptions += `<option value="${code.id}" ${selected}>${code.code_name}</option>`;
          });

          let newRow = `
                            <tr class="main-row" data-row-id="${index}">
                                <td><select name="material[supplier][]" class="form-select select2" required>${supplierOptions}</select></td>
                                <td><select name="material[category][]" class="form-select select2" required>${categoryOptions}</select></td>
                                <td><select name="material[product][]" class="form-select select2" required>${productOptions}</select></td>
                                <td><select name="material[unit][]" class="form-select select2" required>${unitOptions}</select></td>
                                <td><input type="text" name="material[qty][${index}][1][]" value="${
            diarymaterial.codeqty?.[0]?.qty || ""
          }" class="form-control" required /></td>
                                <td><select name="material[code][${index}][]" class="form-select select2" required>${codeOptions}</select></td>
                                <td><i class="fa-solid fa-circle-plus edit_more_material_code" style="color:green; font-size:20px !important"></i></td>
                                <td><input type="text" name="material[docket_number][]" value="${
                                  diarymaterial.docket_number
                                }" class="form-control" required /></td>
                                <td>
                                    ${
                                      diarymaterial.docket_file
                                        ? `<a href="/storage/diary/material/dockets/${diarymaterial.docket_file}" target="_blank">View Existing File</a>`
                                        : ""
                                    }
                                    <input type="file" name="material[docket][]" class="form-control docket" />
                                </td>
                                <td>
                                    <input type="checkbox" name="material[confirm_qty][]" 
                                        value="2" id="confirm_qty_${index}"
                                        ${
                                          diarymaterial.confirm_qty == 1
                                            ? 'checked="checked"'
                                            : ""
                                        } />
                                        <label for="confirm_qty_${index}" class="form-label"> </label>
                                </td>
                                <td>
                                    <input type="checkbox" name="material[confirm_quality][]" 
                                        value="2" id="confirm_quality_${index}"
                                        ${
                                          diarymaterial.confirm_quality == 1
                                            ? 'checked="checked"'
                                            : ""
                                        } />
                                        <label for="confirm_quality_${index}" class="form-label"> </label>
                                </td>
                                ${
                                  index !== 0
                                    ? `<td><i class="fa fa-trash-alt"></i></td>`
                                    : ""
                                }
                            </tr>
                        `;

          $("#material_labour_table tbody").append(newRow);
          if (diarymaterial.codeqty.length > 1) {
            diarymaterial.codeqty.slice(1).forEach(function (codeItem) {
              let extraRow = `
                                    <tr class="extra-code-row" data-row-id="${index}">
                                        <td colspan="4"></td>
                                        <td><input type="text" name="material[qty][${index}][1][]" value="${
                codeItem.qty
              }" class="form-control" required /></td>
                                        <td><select name="material[code][${index}][]" class="form-select select2" required>
                                            ${labourLeaveCode
                                              .map(
                                                (code) =>
                                                  `<option value="${code.id}" ${
                                                    code.id == codeItem.code_id
                                                      ? "selected"
                                                      : ""
                                                  }>${code.code_name}</option>`
                                              )
                                              .join("")}
                                        </select></td>
                                        <td><i class="fa-solid fa-circle-minus remove-extra-row-btn" style="color:red"></i></td>
                                        <td colspan="5"></td>
                                    </tr>
                                `;
              $("#material_labour_table tbody").append(extraRow);
            });
          }
        });
        $("#notes").val(data[0].notes || "");
        $(".select2").select2();
      } else {
        let supplierOptions = '<option value="">SELECT</option>';
        $.each(suppliers, function (i, supplier) {
          supplierOptions += `<option value="${supplier.id}">${supplier.name}</option>`;
        });

        let categoryOptions = '<option value="">SELECT</option>';
        $.each(productCategories, function (i, category) {
          categoryOptions += `<option value="${category.id}">${category.name}</option>`;
        });

        let productOptions = '<option value="">SELECT</option>';
        $.each(products, function (i, product) {
          productOptions += `<option value="${product.id}">${product.name}</option>`;
        });

        let unitOptions = '<option value="">SELECT</option>';
        $.each(units, function (i, unit) {
          unitOptions += `<option value="${unit.id}">${unit.name}</option>`;
        });

        let codeOptions = '<option value="">SELECT</option>';
        $.each(labourLeaveCode, function (i, code) {
          codeOptions += `<option value="${code.id}">${code.code_name}</option>`;
        });

        let emptyRow = `
                        <tr class="main-row" data-row-id="1">
                            <td><select name="material[supplier][]" class="form-select select2" required>${supplierOptions}</select></td>
                            <td><select name="material[category][]" class="form-select select2" required>${categoryOptions}</select></td>
                            <td><select name="material[product][]" class="form-select select2" required>${productOptions}</select></td>
                            <td><select name="material[unit][]" class="form-select select2" required>${unitOptions}</select></td>
                            <td><input type="text" name="material[qty][0][1][]" value="" class="form-control" required /></td>
                            <td><select name="material[code][0][]" class="form-select select2" required>${codeOptions}</select></td>
                            <td><i class="fa-solid fa-circle-plus edit_more_material_code" style="color:green; font-size:20px !important"></i></td>
                            <td><input type="text" name="material[docket_number][]" value="" class="form-control" required /></td>
                            <td>
                                <input type="file" name="material[docket][]" class="form-control docket" />
                            </td>
                            <td>
                                <input type="checkbox" name="material[confirm_qty][]" value="2" id="confirm_qty_0"/>
                                <label for="confirm_qty_0" class="form-label"> </label>
                            </td>
                            <td>
                                <input type="checkbox" name="material[confirm_quality][]" value="2" id="confirm_quality_0" />
                                <label for="confirm_quality_0" class="form-label"> </label>
                            </td>
                        </tr>
                    `;
        $("#material_labour_table tbody").empty();
        $("#material_labour_table tbody").append(emptyRow);
        $("#notes").val("");
        showError("No data available for the selected date. Try another date!");
        $(".select2").select2();
      }
    },
    error: function (xhr, status, error) {
      console.error("AJAX Error:", error);
      // alert("Error fetching data!");
      $("table tbody").empty();
      $("#notes").val("");
      showError1("Please select a date to proceed.");
    },
  });
});

$("#diary_subcontractor_date").change(function () {
  let selectedDate = $(".diary_labour_date").val();

  $.ajax({
    url: getSubcontractorLatestRecordRoute,
    type: "GET",
    data: { dairy_date: selectedDate },
    dataType: "json",
    success: function (data) {
      $(".error-message").remove();
      $("#subcontractor_table tbody").empty();
      $("#notes").val("");

      let createOptions = (list, selectedId) =>
        list
          .map(
            (item) =>
              `<option value="${item.id}" ${
                item.id == selectedId ? "selected" : ""
              }>${item.name || item.code || item.asset_code}</option>`
          )
          .join("");

      if (data && data.length > 0) {
        data.forEach(function (subcontractor, index) {
          let selectedSubcontractorId = subcontractor.subcontractor_id || "";
          let selectedAssetId = subcontractor.assets_id || "";
          let selectedWorkTypeId = subcontractor.work_type?.id || "";
          let selectedUnitId = subcontractor.unit || "";
          let selectedCodeId = subcontractor.hourqty?.[0]?.code_id || "";
          let docketNumber = subcontractor.docket ?? "";
          let docketFile = subcontractor.docket_file ?? "";

          let mainRow = `
                            <tr class="main-row" data-row-id="${index}">
                                <td><select name="subcontractor[subcont][]" class="form-select select2" required>
                                    <option value="">SELECT</option>${createOptions(
                                      businessNames,
                                      selectedSubcontractorId
                                    )}</select></td>
                                <td><select name="subcontractor[asset][]" class="form-select select2" required>
                                    <option value="">SELECT</option>${createOptions(
                                      assets,
                                      selectedAssetId
                                    )}</select></td>
                                <td><select name="subcontractor[work_type][]" class="form-select select2" required>
                                    <option value="">SELECT</option>${createOptions(
                                      worksType,
                                      selectedWorkTypeId
                                    )}</select></td>
                                <td><select name="subcontractor[unit][]" class="form-select select2 select-units" required>
                                    <option value="">SELECT</option>${createOptions(
                                      units,
                                      selectedUnitId
                                    )}</select></td>
                                <td><select name="subcontractor[code][${index}][1][]" class="form-select select2" required>
                                    <option value="">SELECT</option>${createOptions(
                                      labourLeaveCode,
                                      selectedCodeId
                                    )}</select></td>
                                <td><input type="text" name="subcontractor[qty][${index}][1][]" value="${
            subcontractor.hourqty?.[0]?.qty || ""
          }" class="form-control" required /></td>
                                <td><i class="fa-solid fa-circle-plus edit_more_subcontractor" style="color:green; font-size:20px"></i></td>
                                <td><input type="text" name="subcontractor[docket_number][]" value="${docketNumber}" class="form-control" required /></td>
                                <td>
                                    ${
                                      docketFile
                                        ? `<a href="/storage/diary/subcontractor/dockets/${docketFile}" target="_blank">View Existing File</a>`
                                        : ""
                                    }
                                    <input type="file" name="subcontractor[docket][]" class="form-control docket" />
                                </td>
                                ${
                                  index !== 0
                                    ? `<td><i class="fa fa-trash-alt remove-row"></i></td>`
                                    : ""
                                }
                            </tr>
                        `;

          $("#subcontractor_table tbody").append(mainRow);

          // Extra codes
          if (subcontractor.hourqty?.length > 1) {
            subcontractor.hourqty.slice(1).forEach(function (extraCodeItem) {
              let extraRow = `
                                    <tr class="extra-code-row" data-row-id="${index}">
                                        <td colspan="4"></td>
                                        <td><select name="subcontractor[code][${index}][1][]" class="form-select select2" required>
                                            <option value="">SELECT</option>${createOptions(
                                              labourLeaveCode,
                                              extraCodeItem.code_id
                                            )}</select></td>
                                        <td><input type="text" name="subcontractor[qty][${index}][1][]" value="${
                extraCodeItem.qty
              }" class="form-control" required /></td>
                                        <td><i class="fa-solid fa-circle-minus remove-extra-row-btn" style="color:red"></i></td>
                                        <td colspan="4"></td>
                                    </tr>
                                `;
              $("#subcontractor_table tbody").append(extraRow);
            });
          }
        });
        $("#notes").val(data[0].notes || "");
        $(".select2").select2();
      } else {
        let emptyRow = `
                        <tr class="main-row" data-row-id="0">
                            <td><select name="subcontractor[subcont][]" class="form-select select2" required>
                                <option value="">SELECT</option>${createOptions(
                                  businessNames,
                                  ""
                                )}</select></td>
                            <td><select name="subcontractor[asset][]" class="form-select select2" required>
                                <option value="">SELECT</option>${createOptions(
                                  assets,
                                  ""
                                )}</select></td>
                            <td><select name="subcontractor[work_type][]" class="form-select select2" required>
                                <option value="">SELECT</option>${createOptions(
                                  worksType,
                                  ""
                                )}</select></td>
                            <td><select name="subcontractor[unit][]" class="form-select select2 select-units" required>
                                <option value="">SELECT</option>${createOptions(
                                  units,
                                  ""
                                )}</select></td>
                            <td><select name="subcontractor[code][0][1][]" class="form-select select2" required>
                                <option value="">SELECT</option>${createOptions(
                                  labourLeaveCode,
                                  ""
                                )}</select></td>
                            <td><input type="text" name="subcontractor[qty][0][1][]" class="form-control" required /></td>
                            <td><i class="fa-solid fa-circle-plus edit_more_subcontractor" style="color:green; font-size:20px"></i></td>
                            <td><input type="text" name="subcontractor[docket_number][]" class="form-control" /></td>
                            <td><input type="file" name="subcontractor[docket][]" class="form-control docket" /></td>
                        </tr>
                    `;
        $("#subcontractor_table tbody").append(emptyRow);
        showError("No data available for the selected date. Try another date!");
        $(".select2").select2();
      }
    },
    error: function (xhr, status, error) {
      console.error("AJAX Error:", error);
      $("#subcontractor_table tbody").empty();
      $("#notes").val("");
      showError1("Please select a date to proceed.");
    },
  });
});

function showError(message) {
  $(".error-message").remove();
  $(".diary_labour_date").after(
    `<p class="error-message" style="color: red;">${message}</p>`
  );
}
function showError1(message) {
  $(".error-message").remove();
  $(".diary_labour_date").after(
    `<p class="error-message" style="color: red;">${message}</p>`
  );
}

$(document).ready(function () {
  $("#plant_diary_add").submit(function (e) {
    e.preventDefault();
    let isValid = true;

    $(this).find("select, input, textarea").removeClass("error-field");
    $(this).find(".error-message").remove();

    $(this)
      .find("select[required], input[required], textarea[required]")
      .each(function () {
        let val = $(this).val();
        console.log("Validating:", this, "Value:", val);
        if ($(this).is("select") && val === "-1") val = ""; // ignore default select
        if (!val || !val.trim()) {
          isValid = false;
          $(this).addClass("error-field");
          if ($(this).closest("td").find(".error-message").length === 0) {
            $(this)
              .closest("td")
              .append(
                '<div class="error error-message">This field is required</div>'
              );
          }
        }
      });

    if (isValid) {
      $(this).unbind("submit").submit();
    }
  });

  $("#plant_diary_add").on(
    "input change",
    "input, select, textarea",
    function () {
      $(this).removeClass("error-field");
      $(this).closest("td").find(".error-message").remove();
    }
  );
});

document.addEventListener("DOMContentLoaded", function () {
  const EPS = 0.0001;
  const form = document.getElementById("plant_diary_add");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    document.querySelectorAll(".error-message").forEach((el) => el.remove());
    document
      .querySelectorAll(".error-field")
      .forEach((el) => el.classList.remove("error-field"));

    let valid = true;
    let firstInvalid = null;

    const tbodyRows = Array.from(
      document.querySelectorAll("#labour_plant_table tbody tr")
    );
    const mainIndices = [];
    tbodyRows.forEach((row, idx) => {
      if (
        row.querySelector(
          "select[name='plant[type][]'], input[name='plant[type][]']"
        )
      ) {
        mainIndices.push(idx);
      }
    });
    if (mainIndices.length === 0) {
      tbodyRows.forEach((row, idx) => {
        if (row.querySelector("[name^='plant[type]']")) mainIndices.push(idx);
      });
    }
    for (let g = 0; g < mainIndices.length; g++) {
      const start = mainIndices[g];
      const end =
        g + 1 < mainIndices.length ? mainIndices[g + 1] : tbodyRows.length;

      const mainRow = tbodyRows[start];
      const totalInput = mainRow.querySelector(
        "select[name='plant[type][]'], input[name='plant[type][]']"
      );
      const totalQty = parseFloat(totalInput?.value) || 0;
      const perCodeInputs = [];
      for (let r = start; r < end; r++) {
        const nodes = Array.from(
          tbodyRows[r].querySelectorAll(
            "select[name^='plant[qty]'], input[name^='plant[qty]']"
          )
        );
        nodes.forEach((n) => {
          if (n === totalInput) return; // just in case
          perCodeInputs.push(n);
        });
      }

      const sumQty = perCodeInputs.reduce(
        (acc, el) => acc + (parseFloat(el.value) || 0),
        0
      );
      console.log(
        `Validator group[${g}] start=${start} total=${totalQty} sum=${sumQty} perCodeCount=${perCodeInputs.length}`
      );

      if (Math.abs(totalQty - sumQty) > EPS) {
        valid = false;
        if (totalInput) totalInput.classList.add("error-field");
        let err = mainRow.querySelector(".error");
        if (!err) {
          const tdNear =
            totalInput?.closest("td") || mainRow.querySelector("td") || mainRow;
          err = document.createElement("div");
          err.className = "error";
          tdNear.appendChild(err);
        }
        err.innerHTML = `<span class="error-message">Total Qty (${totalQty}) and per-code Qty sum (${sumQty}) must be equal</span>`;

        perCodeInputs.forEach((pc) => pc.classList.add("error-field"));
        if (!firstInvalid) firstInvalid = totalInput || perCodeInputs[0];
      } else {
        if (totalInput) totalInput.classList.remove("error-field");
        const err = mainRow.querySelector(".error");
        if (err) err.innerHTML = "";
        perCodeInputs.forEach((pc) => pc.classList.remove("error-field"));
      }
    }

    if (!valid) {
      e.preventDefault();
      if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: "smooth", block: "center" });
        try {
          firstInvalid.focus({ preventScroll: true });
        } catch (ex) {
          /* ignore */
        }
      }
    }
  });

  form.addEventListener("change", function (ev) {
    const el = ev.target;
    if (!el) return;
    if (
      el.name &&
      (el.name.startsWith("plant[type]") || el.name.startsWith("plant[qty]"))
    ) {
      el.classList.remove("error-field");
      const tr = el.closest("tr");
      if (tr) {
        const err = tr.querySelector(".error");
        if (err) err.innerHTML = "";
      }
    }
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const forms = document.querySelectorAll(
    "#labour_diary_add, #labour_diary_edit, #labour_hire_diary_add, #labour_hire_diary_edit, #material_diary_add"
  );

  forms.forEach((form) => {
    form.addEventListener("submit", function (event) {
      let isValid = true;

      // clear previous errors
      form
        .querySelectorAll(".error-message, .checkbox-error, .error")
        .forEach((el) => el.remove());

      /* -----------------------------
         REQUIRED FIELD VALIDATION
      ------------------------------*/
      form
        .querySelectorAll(
          "input[required], select[required], textarea[required]"
        )
        .forEach((field) => {
          const td = field.closest("td") || field.parentElement;
          let errorMsg = td.querySelector(".error-message");

          if (!errorMsg) {
            errorMsg = document.createElement("span");
            errorMsg.className = "text-danger error-message";
            td.appendChild(errorMsg);
          }

          if (field.type === "checkbox") {
            errorMsg.remove();
          } else if (field.value.trim() === "") {
            errorMsg.textContent = "This field is required.";
            isValid = false;
          } else if (field.type === "email") {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(field.value.trim())) {
              errorMsg.textContent = "Please enter a valid email.";
              isValid = false;
            } else {
              errorMsg.remove();
            }
          } else {
            errorMsg.remove();
          }
        });

      /* -----------------------------
         CHECKBOX GROUP VALIDATION
      ------------------------------*/
      const checkboxGroups = {};
      form
        .querySelectorAll('input[type="checkbox"][data-group]')
        .forEach((cb) => {
          const group = cb.dataset.group;
          if (!checkboxGroups[group]) checkboxGroups[group] = [];
          checkboxGroups[group].push(cb);
        });

      for (const group in checkboxGroups) {
        const anyChecked = checkboxGroups[group].some((cb) => cb.checked);
        const td = checkboxGroups[group][0].closest("td");
        let error = td.querySelector(".checkbox-error");

        if (!anyChecked) {
          if (!error) {
            error = document.createElement("span");
            error.className = "text-danger checkbox-error";
            error.textContent = "Please select at least one option.";
            td.appendChild(error);
          }
          isValid = false;
        } else if (error) {
          error.remove();
        }
      }

      /* -----------------------------
         HOURS PER CODE VALIDATION
         (Labour Hire only)
      ------------------------------*/
      if (form.id === "labour_hire_diary_add" || form.id === "labour_hire_diary_edit") {
        const mainRows = form.querySelectorAll(
          "#labour_hire_table tbody tr.main-row"
        );

        mainRows.forEach((mainRow) => {
          const totalInput = mainRow.querySelector(".total_time");
          let totalHours = parseFloat(totalInput?.value);
          totalHours = isNaN(totalHours) ? 0 : Number(totalHours.toFixed(2));

          let sumCodeHours = 0;

          // main row
          mainRow.querySelectorAll(".hours_per_code").forEach((input) => {
            let v = parseFloat(input.value);
            if (!isNaN(v)) sumCodeHours += v;
          });

          // extra rows until next main row
          let next = mainRow.nextElementSibling;
          while (next && !next.classList.contains("main-row")) {
            next.querySelectorAll(".hours_per_code").forEach((input) => {
              let v = parseFloat(input.value);
              if (!isNaN(v)) sumCodeHours += v;
            });
            next = next.nextElementSibling;
          }

          sumCodeHours = Number(sumCodeHours.toFixed(2));

          if (sumCodeHours > totalHours) {
            isValid = false;

            let errorDiv = mainRow.querySelector(".error");
            if (!errorDiv) {
              errorDiv = document.createElement("div");
              errorDiv.className = "error text-danger mt-1";
              mainRow.querySelector("i.fa-circle-plus")?.after(errorDiv);
            }

            errorDiv.textContent =
              "HRS ENTERED MUST MATCH HRS TOTAL.";
          }
        });
      }

      /* -----------------------------
         FINAL DECISION
      ------------------------------*/
      if (!isValid) {
        event.preventDefault();
      }
    });
  });
});


document.addEventListener("DOMContentLoaded", function () {
  const pairs = [
    { checkbox: "prestart_meeting", file: "form[prestart_meeting][]" },
    { checkbox: "staff_induction", file: "form[staff_indications][]" },
    { checkbox: "incident_reports", file: "form[incident_reports][]" },
    { checkbox: "toolbox_meeting", file: "form[toolbox_meeting][]" },
    { checkbox: "site_audit", file: "form[site_audit][]" },
    {
      checkbox: "plant_movement_record",
      file: "form[plant_movement_record][]",
    },
    {
      checkbox: "weekly_site_inspection",
      file: "form[weekly_site_inspection][]",
    },
  ];
  pairs.forEach(function (item) {
    const checkbox = document.getElementById(item.checkbox);
    const fileInput = document.querySelector(`input[name="${item.file}"]`);
    if (checkbox && fileInput) {
      checkbox.addEventListener("change", function () {
        if (this.checked) {
          fileInput.setAttribute("required", "required");
        } else {
          fileInput.removeAttribute("required");
        }
      });
    }
  });
});


document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("submit-diary");
  if (!form) return;

  // Disable native validation
  form.setAttribute("novalidate", true);

  let clickedButton = null;

  // Detect which submit button was clicked
  document.querySelectorAll('input[type="submit"]').forEach(btn => {
    btn.addEventListener("click", function () {
      clickedButton = this.name;
    });
  });

  // Checkbox change handler
  document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {

    checkbox.addEventListener("change", function () {

      const uploadName = checkbox.name.replace("_checkbox", "_upload");
      const uploadInput = document.querySelector(
        `input[type="file"][name="${uploadName}"]`
      );

      if (!uploadInput) return;

      if (checkbox.checked) {
        uploadInput.setAttribute("required", "required");
      } else {
        uploadInput.removeAttribute("required");
        removeUploadError(uploadInput);
      }

      removeCheckboxError(checkbox);
    });

  });

  // Form submit handler
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    // Skip validation for Save Draft
    if (clickedButton === "save_draft") {
      HTMLFormElement.prototype.submit.call(form);
      return;
    }

    let valid = true;

    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {

      if (!checkbox.checked) return;

      const uploadName = checkbox.name.replace("_checkbox", "_upload");
      const uploadInput = document.querySelector(
        `input[type="file"][name="${uploadName}"]`
      );

      if (!uploadInput || !uploadInput.files.length) {
        valid = false;
        showUploadError(uploadInput, "File upload is required.");
      } else {
        removeUploadError(uploadInput);
      }

    });

    if (valid) {
      HTMLFormElement.prototype.submit.call(form);
    }
  });

  /* ==========================
     ERROR HANDLERS
     ========================== */

  function showUploadError(input, message) {
    if (!input) return;

    input.classList.add("is-invalid");

    if (
      input.nextElementSibling &&
      input.nextElementSibling.classList.contains("error-text")
    ) return;

    const error = document.createElement("div");
    error.className = "error-text text-danger mt-1";
    error.textContent = message;

    input.insertAdjacentElement("afterend", error);
  }

  function removeUploadError(input) {
    if (!input) return;

    input.classList.remove("is-invalid");

    if (
      input.nextElementSibling &&
      input.nextElementSibling.classList.contains("error-text")
    ) {
      input.nextElementSibling.remove();
    }
  }

  function removeCheckboxError(checkbox) {
    const parentDiv = checkbox.closest(".sub");
    if (
      parentDiv &&
      parentDiv.nextElementSibling?.classList.contains("error-text")
    ) {
      parentDiv.nextElementSibling.remove();
    }
  }

});


$(document).ready(function () {
  $("form").validate({
    errorPlacement: function (error, element) {
      if (element.attr("type") === "checkbox") {
        // Checkbox ke liye error label ko uske corresponding label ke baad insert karo
        error.insertAfter(element.next("label"));
      } else {
        error.insertAfter(element);
      }
    },
  });
});
