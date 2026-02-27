@extends('layouts.admin.master.master',['layout'=>'email_template'])

@section('title', 'NEO - Manage Email Template')

@section('content')
<section class="content user list">
    <div class="col-12">
        <div class="box">
            <div class="box-header">
                <h4 class="box-title">Manage Email Template</h4>
              </div>
              <div class="box-body">
                <div class="row cms-cols">
                    <div class="col-lg-5 col-xl-3 mb-2">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h4>{{ __("List") }}</h4>
                                </div>
                                <div class="table-responsive pages-list-data">
                                    <table class="table table-striped w-100" id="table">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">{{ __("Templates Name") }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($email_templates as $email_template)
                                            <tr class="page-title active-page email-page-detail" data-email_template_id="{{ $email_template->id }}" data-show_url="{{route('admin.email.show', ['id'=> $email_template->id]) }}" data-update_url="{{route('admin.email.update') }}">
                                                <td>
                                                    <a class="text-body d-block" href="javascript:void(0)">{{ $email_template->label }}</a>
                                                </td>
                                            </tr>
                                            @empty
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-xl-9 mb-2">
                        <div class="card">
                            <div class="card-body p-3" id="edit_page_content">
                                <div class="row">
                                   
                                    <div class="col-12 text-right">
                                        <button type="button" class="btn btn-info" id="update_email_template"> {{ __("Update") }}</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="hidden" id="email_template_id" value="">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <label for="title" class="control-label">{{ __("Subject") }}</label>
                                                <input class="form-control" id="subject" placeholder="Subject" name="subject" type="text">
                                                <span class="text-danger error-text updatetitleError"></span>
                                            </div>
                                            <div class="col-md-10 mb-3">
                                                <label for="title" class="control-label">{{ __("Content") }}</label>
                                                <textarea class="form-control" id="editor" placeholder="Content" rows="6" name="meta_keyword" cols="10"></textarea>
                                            </div>
                                            <div class="col-md-2 mb-3">
                                                <label for="title" class="control-label">{{ __("Tags") }}:-<div id="tags" disabled=""></div></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
        </div>
    </div>


@endsection

