@extends('admin/layouts.backend')
@section('title', 'Add Stadium')
@section('content')
<section id="content-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="content-header">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="content-title">Dashboard</h2>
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
                                    <a href="{{ asset('admin/stadium') }}" data-abc="true">Stadium</a>
                                </li>
                                <li class="breadcrumb-item active"><a href="{{ asset('admin/add-stadium') }}" data-abc="true">Add Stadium</a>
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
                            <h3 class="box-title">1) Add Stadium</h3>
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
                        <form role="form" action="{{ asset('admin/add_stadium_action') }}" method="POST" enctype='multipart/form-data' class="stadium-form">
                            @CSRF
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="name">Name <span style="color:red;">*</span></label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror" id="name"
                                                placeholder="Name" value="{{ old('name') }}" required>
                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="email">Email <span style="color:red;">*</span></label>
                                            <input type="text" name="email"
                                                class="form-control @error('email') is-invalid @enderror" id="name"
                                                placeholder="Email" value="{{ old('email') }}" required>
                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="password">{{ __('Password') }} <span
                                                    style="color:red;">*</span></label>
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                name="password" placeholder="Password" required
                                                autocomplete="new-password">
                                            @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="password_confirmation">{{ __('Confirm Password') }} 
                                                <span style="color:red;">*</span>
                                            </label>
                                            <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" Placeholder="Confirm password" required autocomplete="new-password">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea name="court_address" class="form-control" placeholder="" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="avatar">{{ __('Profile') }} <span style="color:red;">*</span></label>
                                            <input id="avatar" type="file"
                                                class="form-control @error('avatar') is-invalid @enderror" name="avatar"
                                                placeholder="Profile Picture">
                                            @error('avatar')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-group border-bottom">
                                            <h3 class="font-weight-bold">Services</h3>
                                        </div>
                                    </div>
                                    @foreach($features as $feature)
                                        <div class="col-6">
                                            <div class="row">
                                                <div class="col-10">
                                                    <label for="feature_{{ $feature->id}}">{{ $feature->name }}</label>
                                                </div>
                                                <div class="col-2 text-right">
                                                    <input type="checkbox" class="" name="stadium_feature[]" value="{{ $feature->id}}" id="feature_{{ $feature->id}}">
                                                </div>
                                            </div>
                                            @error($feature->id)
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    @endforeach

                                    <div class="col-12">
                                        <div class="stadium-gallery-container">
                                            <fieldset class="form-group">
                                                <label for="pro-image"><strong>Upload Galleries</strong></label>
                                                <input type="file" id="pro-image" class="form-control" onclick="$('#pro-image').click()" name="stadium_galleries[]" multiple />
                                            </fieldset>
                                            <div class="preview-images-zone" style="display:none;">
                                                <div class="col-12 h5 p-0">Galleries</div>
                                            </div>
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
@section('css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection
@section('javascript')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
@endsection