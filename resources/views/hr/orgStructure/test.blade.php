@extends('layouts.hr.master.master',['layout'=>'orgTest'])
@section('title', 'NEO Org Structure')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<section class="content client list">
   <div class="row">
    <div class="col-12">
         <div class="box">
            <div class="content-header view client mb-4">
              <div class="d-flex align-items-center">
                <div class="me-auto">
                  <h3 class="page-title text-uppercase">Org Structure</h3>
                </div>
              </div>
            </div>
            <span id="chart-export-panel" class="radio-panel">
              <input type="radio" name="chart-export" id="rd-png" value="png" checked="true"><label for="rd-png">PNG</label>
              <input type="radio" name="chart-export" id="rd-pdf" value="pdf"><label for="rd-pdf">PDF</label>
              <input type="radio" name="chart-export" id="rd-json" value="json"><label for="rd-json">JSON</label>
              <button type="button" class="btn btn-primary" id="btn-export">Export</button>
            </span>
        		
        		<div id="edit-panel">
              <span id="chart-state-panel" class="radio-panel">
                <input type="radio" name="chart-state" id="rd-view" value="view"><label for="rd-view">View</label>
                <input type="radio" name="chart-state" id="rd-edit" value="edit" checked="true"><label for="rd-edit">Edit</label>
              </span>
        			<p>
        		    <label class="selected-node-group">Selected Node:</label>
        		    <input type="text" id="selected-node" class="selected-node-group" placeholder="PostID">

                <input type="hidden" id="selected-node-parent_id">
        		    <button class="button btn btn-primary" id="btn-edit-selected-node">Edit</button>
        		    <button type="button" class="btn btn-primary" id="btn-delete-nodes">Delete</button>
                <br>
        			  <ul id="new-nodelist">
        			    <li><label>New node:</label><input type="text" class="new-node" placeholder="New PostID"></li>
        			  </ul>
        			  <button class="btn-inputs btn btn-primary" id="btn-add-input">+</button>
        			  <button class="btn-inputs btn btn-primary" id="btn-remove-input">-</button>
        			  <span id="node-type-panel" class="radio-panel">        			 
        			    <input type="radio" name="node-type" id="rd-child" value="children"><label for="rd-child">Child</label>
        			    <input type="radio" name="node-type" id="rd-sibling" value="siblings"><label for="rd-sibling">Sibling</label>
        			  </span>
        			  <button type="button" class="btn btn-primary" id="btn-add-nodes">Add</button>
        			  <button type="button" class="btn btn-primary" id="btn-reset">Reset</button>
              </p>
        		</div>
        		<div id="chart-container"></div>
          </div>
        </div>
    </div>
</section>

@endsection

<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/orgchart/3.1.3/js/jquery.orgchart.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js'></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script id="rendered-js" >
  var addNodesUrl="{{ route('hr.addnodes') }}";
  var editNodesUrl="{{ route('hr.editNodes') }}";
  var deleteNodesUrl="{{ route('hr.deleteNode') }}";
  (function ($) {
    function download(content, fileName, contentType) {
      var a = document.createElement("a");
      var file = new Blob([content], { type: contentType });
      a.href = URL.createObjectURL(file);
      a.download = fileName;
      a.click();
    }
    var datascource;

    $(function () { 
      var datascource = <?php echo $transformedDataJson; ?>;

      var getId = function () {
        return new Date().getTime() * 1000 + Math.floor(Math.random() * 1001);
      };
      var nodeTemplate = function (data) {    
      directReports = "";
      return `
          <div class="title">${data.name} ${directReports}</div> 
          <div class="parent_id d-none">${data.id}</div> 
        `;
    };


    var oc = $("#chart-container").orgchart({
        data: datascource,
        nodeTemplate: nodeTemplate,
        nodeTitle: "name",
        nodeId: "id",
        nodeContent: "title",       
        pan: true,
        zoom: true,
        draggable: true,       
        createNode: function ($node, data) {
          $node[0].id = getId();
          //Mouse doubleclick
          $node.on("dblclick", function () {
            self.Data.SelectTextsInColumn(1, false, data.path);
          });
        } 
    });

    $("#btn-export").on("click", function () {
      $("#btn-reset").click(); //clears any highlighted nodes
      exportFilename = "PostsOrgChart.json";
      exportFileExtnesion = $("[id$='chart-export-panel']").
      find(":checked").
      val();

      if (exportFileExtnesion == "json") {
        var hierarchy = oc.getHierarchy("True");
        var tree = JSON.stringify(hierarchy);
        download(tree, exportFilename, "text/plain");
      } else {
        oc.export(exportFilename, exportFileExtnesion);
      }
    });

    oc.$chartContainer.on("click", ".node", function () {
      var $this = $(this);
      $("#selected-node").val($this.find(".title").text()).data("node", $this);  
      $("#selected-node-parent_id").val($this.find(".parent_id").text()).data("node", $this);      

      //alert($this.find('.title').text() + ' ' + $this.find('.content').text());
    });

    oc.$chartContainer.on("click", ".orgchart", function (event) {
      if (!$(event.target).closest(".node").length) {
        $("#selected-node").val("");
        $("#selected-node-content").val("");
        $("#selected-node-parent_id").val("");
      }
    });

    $('input[name="chart-state"]').on("click", function () {
      $(".orgchart").toggleClass("edit-state", this.value !== "view");
      $("#edit-panel").toggleClass("edit-state", this.value === "view");
      if ($(this).val() === "edit") {
        $(".orgchart").
        find(".hidden").
        removeClass("hidden").
        end().
        find(".hierarchy").
        removeClass(
        "isCollapsedDescendant isChildrenCollapsed isSiblingsCollapsed isCollapsedSibling").

        find(".node").
        removeClass("slide-up slide-down slide-right slide-left");
      } else {
        $("#btn-reset").trigger("click");
      }
    });

    $('input[name="node-type"]').on("click", function () {
      var $this = $(this);
      if ($this.val() === "parent") {
        $("#edit-panel").addClass("edit-parent-node");
        $("#new-nodelist").children(":gt(0)").remove();
      } else {
        $("#edit-panel").removeClass("edit-parent-node");
      }
    });

    $("#btn-add-input").on("click", function () {
      $("#new-nodelist").append(
      '<li><label>new node:</label><input type="text" class="new-node" placeholder="New PostID"></li>');

    });

    $("#btn-remove-input").on("click", function () {
      var inputs = $("#new-nodelist").children("li");
      if (inputs.length > 1) {
        inputs.last().remove();
      }
    });

    $("#btn-add-nodes").on("click", function () {
      var $chartContainer = $("#chart-container");
      var nodeVals = [];
      $("#new-nodelist").
      find(".new-node").
      each(function (index, item) {
        var validVal = item.value.trim();
        if (validVal.length) {
          nodeVals.push(validVal);
        }
      });
      var parentId = $("#selected-node-parent_id").val();
      var nodeType = $('input[name="node-type"]:checked').val();
     
      $.ajax({
        url: addNodesUrl,
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            name: nodeVals[0],          
            parent_id: parentId, 
            nodeType:nodeType,         
        },
        success: function (response) {
            toastr.success('Added Successfully');
            setTimeout(function () {
              location.reload();
            }, 3000);
        },
        error: function (error) {
           
            // Handle error
        }
    });
      
      var $node = $("#selected-node").data("node");
      if (!nodeVals.length) {
        alert("Please input value for new node");
        return;
      }
      var nodeType = $('input[name="node-type"]:checked');
      if (!nodeType.length) {
        alert("Please select a node type");
        return;
      }
      if (nodeType.val() !== "parent" && !$(".orgchart").length) {
        alert(
        "Please create the root node firstly when you want to build up the orgchart from the scratch");

        return;
      }
      if (nodeType.val() !== "parent" && !$node) {
        alert("Please select one node in orgchart");
        return;
      }
      if (nodeType.val() === "parent") {
        if (!$chartContainer.children(".orgchart").length) {
          // if the original chart has been deleted
          oc = $chartContainer.orgchart({
            data: { name: nodeVals[0] },
            chartClass: "edit-state",
            exportButton: true,
            exportFilename: "PostsOrgChart",
            createNode: function ($node, data) {
              $node[0].id = getId();
            } });

        } else {
          oc.addParent($chartContainer.find(".node:first"), {
            name: nodeVals[0],
            title: "parent",
            id: getId(),
            className: "new-parent" });

        }
      } else if (nodeType.val() === "siblings") {
        if ($node[0].id === oc.$chart.find(".node:first")[0].id) {
          alert(
          "You are not allowed to directly add sibling nodes to root node");

          return;
        }
        oc.addSiblings(
        $node,
        nodeVals.map(function (item) {
          return {
            name: item,
            title: "sibling",
            relationship: "110",
            id: getId(),
            className: "new-sibling" };

        }));

      } else {
        if (!$node.siblings(".nodes").length) {
          var rel = nodeVals.length > 1 ? "110" : "100";
          oc.addChildren(
          $node,
          nodeVals.map(function (item) {
            return {
              name: item,
              title: "child",
              relationship: rel,
              id: getId(),
              className: "new-child" };
            //this is a new child node
          }));

        } else {
          oc.addSiblings(
          $node.siblings(".nodes").find(".node:first"),
          nodeVals.map(function (item) {
            return {
              name: item,
              title: "child-sibling",
              relationship: "110",
              id: getId(),
              className: "new-child-sibling" };
            //this is a new child sibling node
          }));

        }
      }
    });

    $("#btn-delete-nodes").on("click", function () {
      var $node = $("#selected-node").data("node");
      if (!$node) {
        alert("Please select one node in orgchart");
        return;
      } else if ($node[0] === $(".orgchart").find(".node:first")[0]) {
        if (
        !window.confirm("Are you sure you want to delete the whole chart?"))
        {
          return;
        }
      }

      var deletedId = $("#selected-node-parent_id").val();
      $.ajax({
            url: deleteNodesUrl,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                deletedId:deletedId,                
            },
            success: function (response) {
                toastr.success('Deleted Successfully');
                setTimeout(function () {
                  location.reload();
                }, 3000);    
            },
            error: function (error) {
               
                // Handle error
            }
        });
      oc.removeNodes($node);
      $("#selected-node").val("").data("node", null);
    });

    $("#btn-reset").on("click", function () {
      $(".orgchart").find(".focused").removeClass("focused");
      $("#selected-node").val("");
      $("#new-nodelist").
      find("input:first").
      val("").
      parent().
      siblings().
      remove();
      $("#new-node-content").val("");
      $("#node-type-panel").find("input").prop("checked", false);
    });

    $("#btn-edit-selected-node").on("click", function () {
      var $node = $("#selected-node").data("node");
      var editedName=$("#selected-node").val();
     
      var editId = $("#selected-node-parent_id").val();
      if (!$node) {
        alert("Please select one node in orgchart");
        return;
      } else {
        $(".node.focused .title").html($("#selected-node").val());
        $.ajax({
            url: editNodesUrl,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                editId:editId,
                name:editedName,
            },
            success: function (response) {
              toastr.success('Edited Successfully');           

              setTimeout(function () {
                location.reload();
              }, 3000);
            },
            error: function (error) {
               
                // Handle error
            }
        });

      }
    });
  });
})(jQuery);
//# sourceURL=pen.js
    </script>
