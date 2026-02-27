<div class="modal center-modal fade" id="labour-type-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-lg">

     <div class="modal-content">

        <div class="modal-header">

           <h5 class="modal-title text-uppercase">Labour Type</h5>

           <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        <div class="modal-body">

            <div class="row">

               

               <div class="form-group">

                  @if(CountDiaryLabourCount($date, $user_id, 1,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) == 0)

                     <label for="labour_type">Labour Type <span class="danger">*</span></label>

                     <select name="labour_type" id="labour_type" class="form-select">

                        <option value="">Select</option>

                        <option value="1" data-route="{{ route('project.engineer.diary.labour.create',[$date,$user_id,1,$uid])}}">LABOUR-NEO</option>

                        <option value="2" data-route="{{ route('project.engineer.diary.labour.create',[$date,$user_id,2,$uid])}}">LABOUR-HIRE</option>

                     </select>

                  @elseif(CountDiaryLabourCount($date, $user_id, 1,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) > 0)

                        <label for="labour_type">Labour Type <span class="danger">*</span></label>

                        <select name="labour_type" id="labour_type" class="form-select">

                           <option value="">Select</option>

                           <option value="1" data-route="{{ route('project.engineer.diary.labour.create',[$date,$user_id,1,$uid])}}">LABOUR-NEO</option>

                           <option value="2" disabled data-route="{{ route('project.engineer.diary.labour.create',[$date,$user_id,2,$uid])}}">LABOUR-HIRE</option>

                        </select>

                  @elseif(CountDiaryLabourCount($date, $user_id, 2,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 1,$uid) > 0)

                        <label for="labour_type">Labour Type <span class="danger">*</span></label>

                        <select name="labour_type" id="labour_type" class="form-select">

                           <option value="">Select</option>

                           <option value="1" disabled data-route="{{ route('project.engineer.diary.labour.create',[$date,$user_id,1,$uid])}}">LABOUR-NEO</option>

                           <option value="2" data-route="{{ route('project.engineer.diary.labour.create',[$date,$user_id,2,$uid])}}">LABOUR-HIRE</option>

                        </select>

                  @else

                        <p class="info text-center">

                           This date has been already diary labour neo and  labour hire added.

                        </p>

                  @endif

              

               </div>

            </div>

        </div>

     </div>

  </div>

</div>