@extends('layouts.admin.master.master',['layout'=>'document'])
@section('title', 'NEO Document List')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content-header">
   <div class="document-heading">
      <div class="d-flex justify-content-between align-items-center">
         <h3 class="page-title">Project Document Register</h3>
         <div class="">
            <a class="btn btn-primary" href="{{ route('admin.documentCategories.project.list') }}">Document Category List</a>
            <button type="button" class="btn btn-secondary" id="downlaod_document_report_button">
               <i class="fa-solid fa-download"></i> Download Document Report
            </button>
            <a class="btn btn-primary" href="{{ route('admin.document.project.add',[$project_id]) }}">
               <i class="fa-solid fa-plus"></i> Add New Document
            </a>
         </div>
      </div>
   </div>
</div>

<section class="content document">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <table class="table" id="document_list_table"
                        data-count="{{ $document_count }}"
                        data-action="{{ route('admin.document.project.datatable.list',[$project_id]) }}">
                        <thead>
                           <tr>
                              <th>Document Title</th>
                              <th>Document Type</th>
                              <th>Document Category</th>
                              <th>Date Submitted</th>
                              <th>Submitted By</th>
                              <th>Project No.</th>
                              <th>Notes</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody></tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<!-- Archive/Unarchive Confirmation Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1" aria-labelledby="archiveModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="archiveModalLabel">
               <i class="fa-solid fa-archive" id="modalIcon"></i> <span id="modalTitle">Archive Document</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <p class="mb-0" id="modalMessage">Are you sure you want to archive this document?</p>
            <p class="text-muted small mb-0" id="modalSubMessage">This action can be reversed later.</p>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
               <i class="fa-solid fa-times"></i> Cancel
            </button>
            <button type="button" class="btn" id="confirmArchiveBtn">
               <i class="fa-solid fa-archive"></i> <span id="confirmBtnText">Yes, Archive</span>
            </button>
         </div>
      </div>
   </div>
</div>

<!-- Success Message Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
         <div class="modal-body text-center py-4">
            <i class="fa-solid fa-check-circle text-success" style="font-size: 3rem;"></i>
            <h5 class="mt-3 mb-2">Success!</h5>
            <p class="mb-0" id="successMessage">Operation completed successfully</p>
         </div>
         <div style="display: flex; justify-content: center; align-items: center; padding-top: 0; padding-bottom: 20px; border: none; background-color: #fff;">
            <button
               style="
      background-color: #28a745; 
      color: #fff; 
      border: none; 
      border-radius: 6px; 
      padding: 10px 24px; 
      font-size: 16px; 
      font-weight: 500; 
      cursor: pointer; 
      transition: all 0.3s ease;"
               onmouseover="this.style.backgroundColor='#218838'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 10px rgba(40, 167, 69, 0.3)'"
               onmouseout="this.style.backgroundColor='#28a745'; this.style.transform='translateY(0)'; this.style.boxShadow='none'"
               onmousedown="this.style.backgroundColor='#1e7e34'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 5px rgba(0,0,0,0.15)'"
               onmouseup="this.style.backgroundColor='#218838'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 10px rgba(40,167,69,0.3)'">
               OK
            </button>
         </div>

      </div>
   </div>
</div>

<!-- Error Message Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
         <div class="modal-body text-center py-4">
            <i class="fa-solid fa-exclamation-circle text-danger" style="font-size: 3rem;"></i>
            <h5 class="mt-3 mb-2">Error!</h5>
            <p class="mb-0" id="errorMessage">Something went wrong</p>
         </div>
         <div style="display: flex; justify-content: center; align-items: center; padding-top: 0; padding-bottom: 20px; border: none; background-color: #fff;">
            <button
               type="button"
               style="
      background-color: #dc3545; 
      color: #fff; 
      border: none; 
      border-radius: 6px; 
      padding: 10px 24px; 
      font-size: 16px; 
      font-weight: 500; 
      cursor: pointer; 
      transition: all 0.3s ease;
    "
               data-bs-dismiss="modal"
               onmouseover="this.style.backgroundColor='#c82333'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 10px rgba(220,53,69,0.3)'"
               onmouseout="this.style.backgroundColor='#dc3545'; this.style.transform='translateY(0)'; this.style.boxShadow='none'"
               onmousedown="this.style.backgroundColor='#bd2130'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 5px rgba(0,0,0,0.15)'"
               onmouseup="this.style.backgroundColor='#c82333'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 10px rgba(220,53,69,0.3)'">
               OK
            </button>
         </div>

      </div>
   </div>
</div>

<style>
   .archive-link {
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-block;
   }

   .archive-link:hover i {
      transform: scale(1.2);
   }

   .archive-link i {
      transition: all 0.3s ease;
   }
</style>

<script>
   var projects = @json($projects);
   var archiveUrl = '';
   var currentDocId = '';
   var isCurrentlyArchived = false;

   // Global function for toggle archive
   function toggleArchiveDocument(url, event, docId, isArchived) {
      if (event) {
         event.preventDefault();
         event.stopPropagation();
      }

      archiveUrl = url;
      currentDocId = docId;
      isCurrentlyArchived = isArchived;

      // Update modal content based on current state
      if (isArchived) {
         // Currently archived, so we're unarchiving
         document.getElementById('modalTitle').textContent = 'Unarchive Document';
         document.getElementById('modalIcon').className = 'fa-solid fa-box-open text-info';
         document.getElementById('modalMessage').textContent = 'Are you sure you want to unarchive this document?';
         document.getElementById('modalSubMessage').textContent = 'The document will be moved back to active documents.';
         document.getElementById('confirmArchiveBtn').className = 'btn btn-info';
         document.getElementById('confirmBtnText').textContent = 'Yes, Unarchive';
         document.querySelector('#confirmArchiveBtn i').className = 'fa-solid fa-box-open';
      } else {
         // Currently active, so we're archiving
         document.getElementById('modalTitle').textContent = 'Archive Document';
         document.getElementById('modalIcon').className = 'fa-solid fa-archive text-warning';
         document.getElementById('modalMessage').textContent = 'Are you sure you want to archive this document?';
         document.getElementById('modalSubMessage').textContent = 'This action can be reversed later.';
         document.getElementById('confirmArchiveBtn').className = 'btn btn-warning';
         document.getElementById('confirmBtnText').textContent = 'Yes, Archive';
         document.querySelector('#confirmArchiveBtn i').className = 'fa-solid fa-archive';
      }

      // Show modal using Bootstrap 5
      var archiveModal = new bootstrap.Modal(document.getElementById('archiveModal'));
      archiveModal.show();
   }

   // Confirm archive/unarchive button click
   document.getElementById('confirmArchiveBtn').addEventListener('click', function() {
      // Hide archive modal
      var archiveModal = bootstrap.Modal.getInstance(document.getElementById('archiveModal'));
      archiveModal.hide();

      // Perform AJAX request
      $.ajax({
         url: archiveUrl,
         method: 'POST',
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         },
         success: function(response) {
            // Update icon color and tooltip immediately
            var $icon = $('#archive-icon-' + currentDocId);
            var $link = $('[data-doc-id="' + currentDocId + '"]');

            if (response.archived) {
               // Now archived
               $icon.removeClass('text-warning').addClass('text-success');
               $link.attr('title', 'Unarchive Document').attr('data-archived', 'true');
            } else {
               // Now unarchived (active)
               $icon.removeClass('text-success').addClass('text-warning');
               $link.attr('title', 'Archive Document').attr('data-archived', 'false');
            }

            // Update the onclick to reflect new state
            var newOnclick = `toggleArchiveDocument("${archiveUrl}", event, ${currentDocId}, ${response.archived})`;
            $link.attr('onclick', newOnclick);

            // Show success modal
            document.getElementById('successMessage').textContent = response.message;
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
         },
         error: function(xhr) {
            // Show error modal
            document.getElementById('errorMessage').textContent = xhr.responseJSON?.message || 'Error updating document status';
            var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
         }
      });
   });
</script>
@endsection

@section('flash')
@include('field.flash_message.message')
@endsection