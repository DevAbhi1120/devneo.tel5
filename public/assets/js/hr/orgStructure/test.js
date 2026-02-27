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