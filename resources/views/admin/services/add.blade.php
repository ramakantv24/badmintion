@extends('admin/layouts.backend')
@section('title', 'Services')
@section('content')
<section id="content-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="content-header">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="content-title">Services</h2>
                    </div>
                    <div class="col-md-6">
                        <div class="page-header-breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ asset('admin/dashboard') }}" data-abc="true">
                                        <i class="fas fa-tachometer-alt"></i> Home
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ asset('admin/services') }}" data-abc="true">Service</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            @if($serviceInfo)    
                                <h3 class="box-title">Edit Service</h3>
                            @else
                                <h3 class="box-title">Add Service</h3>
                            @endif
                        </div>
                        <!-- /.box-header -->
                        <!-- form start -->
                        @if(session()->has('success'))
                        <div class="alert alert-success">
                            <strong>Success!</strong> {{ session()->get('success') }}
                        </div>
                        @endif
                        @if(session()->has('error'))
                        <div class="alert alert-danger">
                            <strong>Warning!</strong> {{ session()->get('error') }}
                        </div>
                        @endif
                        <form role="form" action="{{ asset('admin/service/storeOrUpdate') }}" method="POST" enctype='multipart/form-data' class="stadium-form">
                            @CSRF
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="name">Name <span style="color:red;">*</span></label>
                                            @if($serviceInfo)
                                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Name" value="{{ $serviceInfo->name }}" required />
                                                <input type="hidden" name="featureID" class="form-control" id="featureID" value="{{ $serviceInfo->id }}" required />
                                            @else
                                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Name" value="{{ old('name') }}" required />
                                            @endif
                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="avatar">{{ __('ICON') }} <span style="color:red;"></span></label>
                                            <input id="avatar" type="file" class="form-control @error('avatar') is-invalid @enderror" name="avatar" data-prev="preview">
                                                @if($serviceInfo)
                                                    @if($serviceInfo->avatar)
                                                        <img class="" id="preview" src="{{ asset('uploads/') }}/{{ $serviceInfo->avatar }}" />
                                                    @else
                                                        <img class="" id="preview" />
                                                    @endif
                                                @else
                                                    <img class="" id="preview" />
                                                @endif
                                            @error('avatar')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer text-right">
                                <button type="submit" class="btn btn-primary" id="stadium-form-submit">Submit</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.box -->
                </div>
            </div>

        </div>
    </div>
</section>
@endsection