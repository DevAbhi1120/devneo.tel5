@extends('layouts.construction_manager.master.master',['layout'=>'dashboard'])
@section('title', 'NEO Dashboard')
@section('content')
<section class="content">
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="box bg-primary-light d-none">
        <div class="box-body d-flex px-0">
          <div class="flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md" style="background-position: right bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-1.svg') }})">
            <div class="row">
              <div class="col-12 col-xl-7">

                <h2>Welcome back, <strong></strong> {{ Auth::user()->name }}</h2>

                {{-- <p class="text-dark my-10 fs-16">
                  Your students complated <strong class="text-warning">80%</strong> of the tasks.
                </p>
                <p class="text-dark my-10 fs-16">
                  Progress is <strong class="text-warning">very good!</strong>
                </p>--}}
              </div>
              <div class="col-12 col-xl-5">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="box">
            <div class="box-body d-flex px-0">
                @if($role_id !=9)
                    <div class="col-lg-3">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.user.index') }}">
                            <span class="badge bg-dark">{{ $data['user_count'] ?? 0 }}</span>
                            <i class="fa fa-users-gear mb-1"></i> <p>Manage Users</p>
                        </a>
                    </div>

                    <div class="col-lg-3">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.diary.list') }}">
                            <span class="badge bg-dark">{{ $data['diary_count'] }}</span>
                            <i class="fa-solid fa-book mb-1"></i> <p>Manage Daily Diary Entry</p>
                        </a>
                    </div>
                @endif
                <div class="col-lg-3">
                    <a class="btn btn-app btn-success" href="{{ route('construction.manager.leave.list.index') }}">
                        <span class="badge bg-dark">{{ $data['leave_count'] }}</span>
                        <i class="fa fa-file-text mb-1"></i> <p>Manage Leaves</p>
                    </a>
                </div>
                <div class="col-lg-3">
                    <a class="btn btn-app btn-success" href="{{ route('construction.manager.timesheet.list.index') }}">
                        <span class="badge bg-dark">{{ $data['timesheet_count'] }}</span>
                        <i class="fa fa-clock-o mb-1"></i> <p>Manage Timesheet</p>
                    </a>
                </div>
				<div class="col-lg-3">
					<a class="btn btn-app btn-success" href="{{ route('construction.manager.receipt.user.list') }}">
						<span class="badge bg-dark">{{ $data['receipt_count'] }}</span>
						<i class="fa-solid fa-receipt mb-1"></i> <p>Manage Receipt</p>
					</a>
				</div>
				<!-- <div class="col-lg-3">
					<a class="btn btn-app btn-success" href="{{ route('construction.manager.docket.index') }}">
						<span class="badge bg-dark">{{ $data['docket_count'] ?? 0 }}</span>
						<i class="fa-solid fa-users mb-1"></i> <p>Manage Dockets list </p>
					</a>
				</div> -->

            </div>
          </div>
        </div>
      </div>
	  @if($role_id !=9)
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="box-body d-flex px-0">
                      <div class="col-lg-3">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.receipt.user.list') }}">
                          <span class="badge bg-dark">{{ $data['receipt_count'] }}</span>
                          <i class="fa-solid fa-receipt mb-1"></i> <p>Manage Receipt</p>
                        </a>
                      </div>
                      <div class="col-lg-3">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.docket.index') }}">
                            <span class="badge bg-dark">0</span>
                            <i class="fa-solid fa-folder mb-1"></i> <p> Manage Docket </p>
                          </a>
                      </div>
                      <div class="col-lg-3">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.field.form.user.list') }}">
                            <span class="badge bg-dark">0</span>
                            <i class="fa-solid fa-plus mb-1"></i> <p> Manage Field Form </p>
                        </a>
                      </div>
                      <div class="col-lg-3">
                        <a class="btn btn-app btn-success" href="{{ route('construction.manager.client.index') }}">
                            <span class="badge bg-dark">0</span>
                            <i class="fa-solid fa-network-wired mb-1"></i> <p> Manage Clients</p>
                        </a>
                      </div>
                        <!-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.docket.index') }}">
                                <span class="badge bg-dark">{{ $data['docket_count'] ?? 0 }}</span>
                                <i class="fa-solid fa-users mb-1"></i> <p>Manage Dockets list </p>
                            </a>
                        </div> -->
                        @if($role_id !=9)
                        <!-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.subcontractor.index') }}">
                                <span class="badge bg-dark">{{ $data['sub_contractor_count'] ?? 0 }}</span>
                                <i class="fa-solid fa-users mb-1"></i> <p>Manage Sub Contractor list</p>
                            </a>
                        </div> -->
                        {{-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.supplier.list') }}">
                              <span class="badge bg-dark">{{ $data['supplier_count'] }}</span>
                              <i class="fas fa-industry mb-1"></i>  <p>Manage Supplier Register</p>
                            </a>
                        </div>
                        <div class="col-lg-3">
                          <a class="btn btn-app btn-success" href="{{ route('construction.manager.asset.list') }}">
                            <span class="badge bg-dark">{{ $data['asset_count'] }}</span>
                            <i class="fas fa-th-list mb-1"></i>  <p>Manage Asset Register</p>
                            </a>
                        </div>

                        <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.invoice.summary') }}">
                                <span class="badge bg-dark">{{ $data['sub_contractor_count'] ?? 0 }}</span>
                                <i class="fa-solid fa-cash-register mb-1"></i> <p>Cashflow Register</p>
                            </a>
                        </div> --}}
                        @endif
                    </div>
                </div>
            </div>
        </div>
		@endif
        @if($role_id !=9)
        <!-- <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="box-body d-flex px-0"> -->
                        <!-- {{-- <div class="col-lg-3">
                          <a class="btn btn-app btn-success" href="{{ route('construction.manager.asset.list') }}">
                            <span class="badge bg-dark">{{ $data['asset_count'] }}</span>
                            <i class="fas fa-th-list mb-1"></i>  <p>Manage Asset Register</p>
                            </a>
                        </div>

                        <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.invoice.summary') }}">
                                <span class="badge bg-dark">{{ $data['sub_contractor_count'] ?? 0 }}</span>
                                <i class="fa-solid fa-cash-register mb-1"></i> <p>Cashflow Register</p>
                            </a>
                        </div> --}} -->
						            <!-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.receipt.user.list') }}">
                                <span class="badge bg-dark">0</span>
                                <i class="fa-solid fa-network-wired mb-1"></i> <p> Manage Receipt Request </p>
                            </a>
                        </div> -->
                        <!-- {{-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.docket.index') }}">
                                <span class="badge bg-dark">0</span>
                                <i class="fa-solid fa-network-wired mb-1"></i> <p> Manage Docket </p>
                            </a>
                        </div>
                        <div class="col-lg-3">
                          <a class="btn btn-app btn-success" href="{{ route('construction.manager.field.form.user.list') }}">
                              <span class="badge bg-dark">0</span>
                              <i class="fa-solid fa-network-wired mb-1"></i> <p> Manage Field Form </p>
                          </a>
                      </div> --}} -->
                        <!-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.my.project.register.list') }}">
                                <span class="badge bg-dark">{{ $data['my_project_register_count'] ?? 0 }}</span>
                                <i class="fa-solid fa-network-wired mb-1"></i> <p> My Projects Register </p>
                            </a>
                        </div>

                        <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.index') }}">
                                <span class="badge bg-dark">{{ $data['project_count'] ?? 0 }}</span>
                                <i class="fa-solid fa-network-wired mb-1"></i> <p>Manage Setup Project List</p>
                            </a>
                        </div> -->

                        <!-- {{-- <div class="col-lg-3">
                            <a class="btn btn-app btn-success" href="{{ route('construction.manager.project.dashboard') }}">
                                <i class="fas fa-th-list mb-1"></i>  <p>Projects</p>
                            </a>
                        </div> --}} -->


                    <!-- </div>
                </div>
            </div>
        </div> -->
        @endif
      <div class="row d-none">
        <div class="col-12 col-xl-6">
          <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Invoice Progress </h4>
              <ul class="box-controls pull-right d-md-flex d-none">
                <li class="dropdown">
                <button class="btn btn-primary px-10 " data-bs-toggle="dropdown" href="#">View List</button>
                </li>
              </ul>
            </div>
            <div class="box-body">
              <div class="d-flex align-items-center mb-30 gap-items-3 justify-content-between">
                <div class="d-flex align-items-center fw-500">
                  <div class="me-15 w-50 d-table">
                    <img src="{{ asset('assets/images/avatar/avatar-1.png') }}" class="avatar avatar-lg rounded10 bg-primary-light" alt="">
                  </div>
                  <div>
                    <a href="#" class="text-dark hover-primary mb-5 d-block fs-16">Amelia-000105</a>
                    <div class="w-200">
                      <div class="progress progress-sm mb-0">
                        <div class="progress-bar progress-bar-primary progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 75%">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <h5 class="fw-600 mb-0 badge badge-pill badge-primary">75%</h5>
                </div>
              </div>
              <div class="d-flex align-items-center mb-30 gap-items-3 justify-content-between">
                <div class="d-flex align-items-center fw-500">
                  <div class="me-15 w-50 d-table">
                    <img src="{{ asset('assets/images/avatar/avatar-2.png') }}" class="avatar avatar-lg rounded10 bg-primary-light" alt="">
                  </div>
                  <div>
                    <a href="#" class="text-dark hover-primary mb-5 d-block fs-16">Johen-000106</a>
                    <div class="w-200">
                      <div class="progress progress-sm mb-0">
                        <div class="progress-bar progress-bar-warning progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="64" aria-valuemin="0" aria-valuemax="100" style="width: 64%">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <h5 class="fw-600 mb-0 badge badge-pill badge-warning">64%</h5>
                </div>
              </div>
              <div class="d-flex align-items-center mb-30 gap-items-3 justify-content-between">
                <div class="d-flex align-items-center fw-500">
                  <div class="me-15 w-50 d-table">
                    <img src="{{ asset('assets/images/avatar/avatar-1.png') }}" class="avatar avatar-lg rounded10 bg-primary-light" alt="">
                  </div>
                  <div>
                    <a href="#" class="text-dark hover-primary mb-5 d-block fs-16">Micheal--000107</a>
                    <div class="w-200">
                      <div class="progress progress-sm mb-0">
                        <div class="progress-bar progress-bar-info progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="59" aria-valuemin="0" aria-valuemax="100" style="width: 59%">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <h5 class="fw-600 mb-0 badge badge-pill badge-info">59%</h5>
                </div>
              </div>
              <div class="d-flex align-items-center mb-30 gap-items-3 justify-content-between">
                <div class="d-flex align-items-center fw-500">
                  <div class="me-15 w-50 d-table">
                    <img src="{{ asset('assets/images/avatar/avatar-1.png') }}" class="avatar avatar-lg rounded10 bg-primary-light" alt="">
                  </div>
                  <div>
                    <a href="#" class="text-dark hover-primary mb-5 d-block fs-16">Amanda-000123</a>
                    <div class="w-200">
                      <div class="progress progress-sm mb-0">
                        <div class="progress-bar progress-bar-danger progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 45%">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <h5 class="fw-600 mb-0 badge badge-pill badge-danger">45%</h5>
                </div>
              </div>
              <div class="d-flex align-items-center gap-items-3 justify-content-between">
                <div class="d-flex align-items-center fw-500">
                  <div class="me-15 w-50 d-table">
                    <img src="{{ asset('assets/images/avatar/avatar-1.png') }}" class="avatar avatar-lg rounded10 bg-primary-light" alt="">
                  </div>
                  <div>
                    <a href="#" class="text-dark hover-primary mb-5 d-block fs-16">Tyler-000129</a>
                    <div class="w-200">
                      <div class="progress progress-sm mb-0">
                        <div class="progress-bar progress-bar-primary progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <h5 class="fw-600 mb-0 badge badge-pill badge-primary">20%</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-6">
          <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Approval Invoice Process</h4>
              <ul class="box-controls pull-right d-md-flex d-none">
                <li class="dropdown">
                <button class="dropdown-toggle btn btn-warning-light px-10" data-bs-toggle="dropdown" href="#">Today</button>
                <div class="dropdown-menu dropdown-menu-end">
                  <a class="dropdown-item active" href="#">Today</a>
                  <a class="dropdown-item" href="#">Yesterday</a>
                  <a class="dropdown-item" href="#">Last week</a>
                  <a class="dropdown-item" href="#">Last month</a>
                </div>
                </li>
              </ul>
            </div>
            <div class="box-body">
              <div id="revenue5" class="min-h-325"></div>
              <div class="d-flex justify-content-center">
                <p class="d-flex align-items-center fw-600 mx-20"><span class="badge badge-xl badge-dot badge-warning me-20"></span> Progress</p>
                <p class="d-flex align-items-center fw-600 mx-20"><span class="badge badge-xl badge-dot badge-primary me-20"></span> Done</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row d-none">
        <div class="col-xl-6">
          <div class="box">
            <div class="box-body d-flex p-0">
              <div class="flex-grow-1 bg-danger p-30 flex-grow-1 bg-img" style="background-position: calc(100% + 0.5rem) bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-3.svg') }})">

                <h4 class="fw-400">User Activity</h4>

                <p class="my-10 fs-16">
                  Grow marketing &amp; sales<br>through product.
                </p>

                <a href="#" class="btn btn-danger-light">Read More</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="box">
            <div class="box-body d-flex p-0">
            <div class="flex-grow-1 bg-primary p-30 flex-grow-1 bg-img" style="background-position: calc(100% + 0.5rem) bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-4.svg') }})">

              <h4 class="fw-400">Based On</h4>

              <div class="mt-5">
                <div class="d-flex mb-10 fs-16">
                  <span class="icon-Arrow-right mt-5 me-10"><span class="path1"></span><span class="path2"></span></span>
                  <span class="text-white">Activities</span>
                </div>

                <div class="d-flex mb-10 fs-16">
                  <span class="icon-Arrow-right mt-5 me-10"><span class="path1"></span><span class="path2"></span></span>
                  <span class="text-white">Sales</span>
                </div>

                <div class="d-flex mb-10 fs-16">
                  <span class="icon-Arrow-right mt-5 me-10"><span class="path1"></span><span class="path2"></span></span>
                  <span class="text-white">Releases</span>
                </div>
              </div>
            </div>
            </div>
          </div>
        </div>
      </div>
      <div class="box bg-transparent no-shadow mb-0 d-none">
        <div class="box-header no-border">
          <h4 class="box-title">Media Files</h4>
          <div class="box-controls pull-right d-md-flex d-none">
            <a href="#">View All</a>
          </div>
        </div>
      </div>
      <div class="box d-none">
        <div class="box-body py-0">
          <div class="table-responsive">
            <table class="table no-border mb-0">
              <tbody>
                <tr>
                  <td>
                    <div class="bg-danger h-50 w-50 l-h-50 rounded text-center">
                      <p class="mb-0 fs-20 fw-600">A1</p>
                    </div>
                  </td>
                  <td class="fw-600">Biology Course</td>
                  <td class="text-fade">StarterReplacement.pdf</td>
                  <td class="fw-500"><span class="badge badge-sm badge-dot badge-warning me-10"></span>Only view</td>
                  <td class="text-fade">78 members</td>
                  <td class="fw-600">47 MB</td>
                </tr>
                <tr>
                  <td>
                    <div class="bg-info h-50 w-50 l-h-50 rounded text-center">
                      <p class="mb-0 fs-20 fw-600">B1</p>
                    </div>
                  </td>
                  <td class="fw-600">Contemporary Art</td>
                  <td class="text-fade">Loremipsum.doc</td>
                  <td class="fw-500 text-warning"><span class="badge badge-sm badge-dot badge-warning me-10"></span>Edit available</td>
                  <td class="text-fade">78 members</td>
                  <td class="fw-600">78 MB</td>
                </tr>
                <tr>
                  <td>
                    <div class="bg-primary h-50 w-50 l-h-50 rounded text-center">
                      <p class="mb-0 fs-20 fw-600">C1</p>
                    </div>
                  </td>
                  <td class="fw-600">Programming Language</td>
                  <td class="text-fade">phpcore.mp3</td>
                  <td class="fw-500"><span class="badge badge-sm badge-dot badge-primary me-10"></span>Only view</td>
                  <td class="text-fade">48 members</td>
                  <td class="fw-600">12 MB</td>
                </tr>
                <tr>
                  <td>
                    <div class="bg-success h-50 w-50 l-h-50 rounded text-center">
                      <p class="mb-0 fs-20 fw-600">A2</p>
                    </div>
                  </td>
                  <td class="fw-600">Geometry Course</td>
                  <td class="text-fade">dummyabz.pdf</td>
                  <td class="fw-500"><span class="badge badge-sm badge-dot badge-primary me-10"></span>Only view</td>
                  <td class="text-fade">24 members</td>
                  <td class="fw-600">18 MB</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <!-- <div class="col-xl-4 col-12">
      <div class="box">
        <div class="box-body">
          <div class="box no-shadow mb-0">
            <div class="box-body px-0 pt-0">
              <div id="calendar" class="dask evt-cal min-h-400"></div>
            </div>
          </div>

          <div class="box no-shadow mb-0 d-none">
            <div class="box-header no-border">
              <h4 class="box-title">Lessons</h4>
              <div class="box-controls pull-right d-md-flex d-none">
                <a href="#">View All</a>
              </div>
            </div>
          </div>
          <div class="px-5 d-none">
            <div class="box bt-5 border-danger rounded">
              <div class="box-body">
                <div class="flex-grow-1">
                  <div class="d-flex align-items-center pe-2 justify-content-between">
                    <h4 class="fw-500">
                      Programming
                    </h4>
                    <div class="dropdown">
                      <a data-bs-toggle="dropdown" href="#" class="px-10 pt-5"><i class="ti-more-alt"></i></a>
                      <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#"><i class="ti-import"></i> Import</a>
                        <a class="dropdown-item" href="#"><i class="ti-export"></i> Export</a>
                        <a class="dropdown-item" href="#"><i class="ti-printer"></i> Print</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="ti-settings"></i> Settings</a>
                      </div>
                    </div>
                  </div>
                  <p class="fs-16">
                    Every Day 10am to 11am
                  </p>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-10">
                  <div class="d-flex">
                    <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                      <img src="{{ asset('assets/images/avatar/avatar-1.png') }}" class="h-50 align-self-end" alt="">
                    </a>
                    <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                      <img src="{{ asset('assets/images/avatar/avatar-3.png') }}" class="h-50 align-self-end" alt="">
                    </a>
                    <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                      <img src="{{ asset('assets/images/avatar/avatar-4.png') }}" class="h-50 align-self-end" alt="">
                    </a>
                  </div>
                  <button type="button" class="waves-effect waves-circle btn btn-circle btn-dark"><i class="mdi mdi-plus"></i></button>
                </div>
              </div>
            </div>
            <div class="box bt-5 border-primary rounded">
              <div class="box-body">
                <div class="flex-grow-1">
                  <div class="d-flex align-items-center pe-2 justify-content-between">
                    <h4 class="fw-500">
                      Core Language
                    </h4>
                    <div class="dropdown">
                      <a data-bs-toggle="dropdown" href="#" class="px-10 pt-5"><i class="ti-more-alt"></i></a>
                      <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#"><i class="ti-import"></i> Import</a>
                        <a class="dropdown-item" href="#"><i class="ti-export"></i> Export</a>
                        <a class="dropdown-item" href="#"><i class="ti-printer"></i> Print</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="ti-settings"></i> Settings</a>
                      </div>
                    </div>
                  </div>
                  <p class="fs-16">
                    Every Day 12pm to 01pm
                  </p>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-10">
                  <div class="d-flex">
                    <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                      <img src="{{ asset('assets/images/avatar/avatar-2.png') }}" class="h-50 align-self-end" alt="">
                    </a>
                    <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                      <img src="{{ asset('assets/images/avatar/avatar-5.png') }}" class="h-50 align-self-end" alt="">
                    </a>
                    <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                      <img src="{{ asset('assets/images/avatar/avatar-6.png') }}" class="h-50 align-self-end" alt="">
                    </a>
                  </div>
                  <button type="button" class="waves-effect waves-circle btn btn-circle btn-dark"><i class="mdi mdi-plus"></i></button>
                </div>
              </div>
            </div>
          </div>

          <div class="box no-shadow mb-0 d-none">
            <div class="box-header no-border">
              <h4 class="box-title">Lessons</h4>
              <div class="box-controls pull-right d-md-flex d-none">
                <a href="#">View All</a>
              </div>
            </div>
          </div>
          <div class="px-5 d-none">
            <div class="box mb-15">
              <div class="box-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <div class="me-15 bg-warning h-50 w-50 l-h-60 rounded text-center">
                      <span class="icon-Book-open fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                      <a href="#" class="text-dark hover-primary mb-1 fs-16">Informatic Course</a>
                      <span class="text-fade">Johen Doe, 19 April</span>
                    </div>
                  </div>
                  <a href="#">
                    <span class="icon-Arrow-right fs-24"><span class="path1"></span><span class="path2"></span></span>
                  </a>
                </div>
              </div>
            </div>
            <div class="box mb-15 d-none">
              <div class="box-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <div class="me-15 bg-primary h-50 w-50 l-h-60 rounded text-center">
                      <span class="icon-Mail fs-24"></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                      <a href="#" class="text-dark hover-primary mb-1 fs-16">Live Drawing</a>
                      <span class="text-fade">Micak Doe, 12 June</span>
                    </div>
                  </div>
                  <a href="#">
                    <span class="icon-Arrow-right fs-24"><span class="path1"></span><span class="path2"></span></span>
                  </a>
                </div>
              </div>
            </div>
            <div class="box mb-0 d-none">
              <div class="box-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <div class="me-15 bg-danger h-50 w-50 l-h-60 rounded text-center">
                      <span class="icon-Book-open fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                      <a href="#" class="text-dark hover-primary mb-1 fs-16">Contemporary Art</a>
                      <span class="text-fade">Potar doe, 27 July</span>
                    </div>
                  </div>
                  <a href="#">
                    <span class="icon-Arrow-right fs-24"><span class="path1"></span><span class="path2"></span></span>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div> -->

  </div>
</section>
@endsection
