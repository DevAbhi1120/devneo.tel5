<div class="modal center-modal fade" id="plant-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Filter</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
			<div class="modal-body">
				<div id="variation_loader" class="filter_loader"></div>

				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="plant_name" id="plant_name" class="form-control" placeholder="Plant Name" />
						</div>
					</div>
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="plant_make" id="plant_make" class="form-control" placeholder="MAKE" />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="plant_model" id="plant_model" class="form-control" placeholder="MODEL" />
						</div>
					</div>

				</div>



			</div>
			<div class="modal-footer d-flex">
				<button type="button" class="btn btn-primary" id="filter-plant">Filter</button>
				<button type="button" class="btn btn-danger clear-variation-filter">Clear Filter</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
