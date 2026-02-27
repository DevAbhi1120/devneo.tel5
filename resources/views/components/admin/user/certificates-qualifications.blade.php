<section>

  <div class="row">

    <div class="col-md-12">



      <div class="float-end">

        <a class="btn btn-certificates" data-bs-toggle="modal" data-bs-target="#certificates-qualifications-modal">Add Certificates/Qualifications</a>

      </div>

      <div class="certificates_success_msg" id="certificates_success_msg"></div>

      <div class="table">

          <table class="table">

            <thead>

              <th>#</th>

              <th>Title</th>

              <th>Expiry</th>

              <th>Attachment</th>

            </thead>

            <tbody id="certificates">

              @if(!empty($profile_data->certificates))

                 @foreach ($profile_data->certificates as $certificate)

                      <tr class="certificate_{{ $certificate->id }}">

                      <td>{{ $loop->iteration }}</td>

                      <td>{{ Str::title($certificate->title) }}</td>

                      <td>{{ isset($certificate->expiry_date) && $certificate->expiry_date ? Carbon\Carbon::parse($certificate->expiry_date)->format('d-m-Y') : '' }}</td>

                      <td>

                        <a href="javascript:void(0)" class="edit_certificate" data-userID="{{ $profile_data->id }}" data-cid="{{ $certificate->id }}" data-action="{{ route('admin.user.edit.certificate',['id'=>$certificate->id]) }}" title="Edit Certificate"><i class="fa-solid fa-pencil"></i></a>

                        <a href="javascript:void(0)" class="view_attachment" data-userID="{{ $profile_data->id }}" data-cid="{{ $certificate->id }}" data-action="{{ route('admin.user.view.attachment') }}" title="View Attachment"><i class="fa-solid fa-eye"></i></a>

                        <a href="javascript:void(0)" class="add_attachment" data-userID="{{ $profile_data->id }}" data-cid="{{ $certificate->id }}" title="Add Attachment"><i class="fa-solid fa-plus"></i></a>

                        <a href="javascript:void(0)" class="delete_certificate" data-userID="{{ $profile_data->id }}" data-cid="{{ $certificate->id }}" data-action="{{ route('admin.user.certificate.delete',['id'=>$certificate->id]) }}" title="Delete Certificate"><i class="fa-solid fa-trash"></i></a>

                      </td>

                     </tr>

                 @endforeach

               @else

               <tr>

                <td colspan="4" class="text-center">No certificates and qualifications are available</td>

              </tr>

              @endif

                

            </tbody>

          </table>

      </div>

    </div>

  </div>

</section>