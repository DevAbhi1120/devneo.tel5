@extends('layouts.admin.master.master', ['layout' => 'payment_rule'])
@section('title', 'NEO - View Payment Rule')
@section('content')

<div class="content-header payment-rule">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">View Payment Rule</h3>
        </div>
        <div class="add-direct-debit-section">
			<div class="form-group">
				<a class="btn btn-primary" href="{{route('admin.payment.rule.list')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
			</div>
		</div>
    </div>
</div>

<section class="content payment-rule">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Supplier Name</label>
                                <div class="form-control bg-light">
                                    {{ $suppliers[$paymentrule->supplier_name] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Payment Date</label>
                                <div class="form-control bg-light">
                                    {{ \Carbon\Carbon::parse($paymentrule->payment_date)->format('d-m-Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Frequency</label>
                                <div class="form-control bg-light">
                                    {{ $frequency_payments[$paymentrule->frequency_payment] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>End Date</label>
                                <div class="form-control bg-light">
                                    {{ \Carbon\Carbon::parse($paymentrule->end_date)->format('d-m-Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Value (Inc. GST)</label>
                                <div class="form-control bg-light">
                                    {{ $paymentrule->value_inc_gst }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Project Number</label>
                                <div class="form-control bg-light">
                                    {{ $projects[$paymentrule->project_number] ?? 'N/A' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Project Code</label>
                                <div class="form-control bg-light">
                                    {{ $paymentrule->project_code ?? '' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Payment Description</label>
                                <div class="form-control bg-light">
                                    {{ $paymentrule->payment_description ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($paymentrule->documents->count() > 0)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Supporting Documents</h5>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>File Name</th>
                                            <th>View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($paymentrule->documents as $document)
                                            @php
                                                $filePath = 'payment_rule/documents/' . $document->file_path;
                                                $url = Storage::url($filePath);
                                            @endphp
                                            <tr>
                                                <td>{{ \Illuminate\Support\Str::limit($document->name, 50) }}</td>
                                                <td>
                                                    <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-primary">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- <div class="text-center mt-4">
                        <a href="{{ route('admin.payment.rule.list') }}" class="btn btn-secondary">Back to List</a>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
