@extends('layouts.hr.master.master',['layout'=>'orgStructure'])
@section('title', 'NEO Office Assets List')
@section('content')

<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Org Structure</h3>
    </div>
     </div>
</div>

<section class="content client list">
   <div class="row">
      <div class="col-12">
         <div class="box">
            
            <div id="chart-container"></div>
                 <div id="edit-panel">
                   <span id="chart-state-panel" class="radio-panel">
                     <input type="radio" name="chart-state" id="rd-view" value="view"><label for="rd-view">View</label>
                     <input type="radio" name="chart-state" id="rd-edit" value="edit" checked="true"><label for="rd-edit">Edit</label>
                   </span>
                   <label class="selected-node-group">selected node:</label>
                   <input type="text" id="selected-node" class="selected-node-group">
                   <label>new node:</label>
                   <ul id="new-nodelist">
                     <li><input type="text" class="new-node"></li>
                   </ul>
                   <i class="fa fa-plus-circle btn-inputs" id="btn-add-input"></i>
                   <i class="fa fa-minus-circle btn-inputs" id="btn-remove-input"></i>
                   <span id="node-type-panel" class="radio-panel">
                     <input type="radio" name="node-type" id="rd-parent" value="parent"><label for="rd-parent">Parent(root)</label>
                     <input type="radio" name="node-type" id="rd-child" value="children"><label for="rd-child">Child</label>
                     <input type="radio" name="node-type" id="rd-sibling" value="siblings"><label for="rd-sibling">Sibling</label>
                   </span>
                   <button type="button" id="btn-add-nodes">Add</button>
                   <button type="button" id="btn-delete-nodes">Delete</button>
                   <button type="button" id="btn-reset">Reset</button>
                 </div>
           
         </div>
      </div>
      <!-- /.col -->
   </div>
   <!-- /.row -->
</section>
@endsection
<script>
  var storeUrl="{{ route('store.org.structure') }}";
</script>