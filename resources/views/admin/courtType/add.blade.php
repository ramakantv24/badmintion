@extends('admin/layouts.backend')
@section('title', 'Add Court')
@section('content')
<section id="content-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="content-header">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="content-title">Court Type</h2>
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
                                    <a href="{{ asset('admin/court-type') }}" data-abc="true">Court</a>
                                </li>
                                <li class="breadcrumb-item active">Add Court</li>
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
                            <h3 class="box-title">Add Court</h3>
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
                        <form role="form" action="{{ asset('admin/court-type/courtStoreOrUpdate') }}" method="POST"
                            enctype='multipart/form-data' class="stadium-form">
                            @CSRF
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="name">Name <span style="color:red;">*</span></label>
                                            @if($courtInfo)
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror" id="name"
                                                placeholder="Name" value="{{ $courtInfo->name }}" required />
                                            <input type="hidden" name="courtTypeID" class="form-control" id="courtTypeID"
                                                value="{{ $courtInfo->id }}" required />
                                            @else
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror" id="name"
                                                placeholder="Name" value="{{ old('name') }}" required />
                                            @endif
                                            @error('name')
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