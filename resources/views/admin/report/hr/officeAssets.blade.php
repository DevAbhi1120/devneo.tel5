@extends('layouts.admin.master.master',['layout'=>'HrReport','type'=>'officeAsset'])
@section('title', 'NEO Dashboard')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title text-uppercase">Office Assets Report</h3>
      </div>
      <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
      </div>
    </div>
</div>
<section class="content leave">
    <div class="row">
        <div class="col-xl-12 col-12">
            <div class="row align-items-start">
                <div class="col-12">
                    <div class="box">
                        <div class="box-body d-block px-0">
                            <table class="table table-responsive table-striped table-bordered" id="assets_datatable">
                                <thead>
                                    <tr>
                                        <th>Asset Type</th>
                                        <th>Allocated</th>
                                        <th>Wasted Cost/Day</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assets as $asset)
                                    <tr>
                                        <td>{{ $asset->officeAssetType->name }}</td>
                                        <td>{{ ucwords($asset->status) }}</td>
                                        <td>{{ $asset->wasted_cost_per_day }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="col-6">
                            <h1>Office Assets Report</h1>
                            <canvas id="officeAssetsChart" width="400" height="200"></canvas>
                            <div id="revenue5"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    var assetLabel = {!! json_encode($assets->pluck('officeAssetType.name')->toArray()) !!};
    var assetData = {!! json_encode($assets->pluck('wasted_cost_per_day')) !!};
</script>
@endsection
