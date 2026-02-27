@if($leave && $leave->certificates->count() > 0)

    @foreach ($leave->certificates as $certificate)

     @php 

        $fileName            = 'leave_form_'.$leave->user_id.'/'.$certificate->file_path;

        $url                 = Storage::url($fileName); 

     @endphp

    <tr>

      <td>{{ $loop->iteration }}</td>

      <td><a href="{{ $url }}" target="_blank">View Certificate</a></td>

    </tr>

    @endforeach

@endif