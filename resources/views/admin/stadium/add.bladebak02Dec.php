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
                                                ame="password" placeholder="Password" required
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
                                            <label for="password-confirm">{{ __('Confirm Password') }} <span
                                                    style="color:red;">*</span></label>
                                            <input id="password-confirm" type="password" class="form-control"
                                                name="password_confirmation" Placeholder="Confirm password" required
                                                autocomplete="new-password">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea name="court_address[]" class="form-control" placeholder="" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="avatar">{{ __('Profile') }} <span
                                                    style="color:red;">*</span></label>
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
                                        <div class="stadium-gallery-container">
                                            <fieldset class="form-group">
                                                <label for="pro-image">Upload Galleries</label>
                                                <input type="file" id="pro-image" name="pro-image" class="form-control" onclick="$('#pro-image').click()" name="stadium_galleries[]" multiple>
                                            </fieldset>
                                            <div class="preview-images-zone" style="display:none;">
                                                <div class="col-12 h5 p-0">Galleries</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="no_of_court">No of Courts<span
                                                    style="color:red;">*</span></label>
                                            <input type="number" name="no_of_court"
                                                class="form-control  @error('no_of_court') is-invalid @enderror"
                                                value="{{ old('no_of_court') }}" id="no_of_court" min="1" />
                                            @error('no_of_court')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <h6 class="box box-primary box-header with-border theme-headings">2) Courts Data</h6>
                                    </div>
                                </div>

                                <div class="row ">
                                    <div class="col-12 court-wrapper">
                                        <div class="court-box court-wrapper-item row" id="court-wrapper-item">
                                            <div class="col-12 border-bottom my-3">
                                                <div class="row">
                                                    <div class="col-10 form-group">
                                                        <h2 class="font-weight-bold court-wrapper-headings">Court Information 1</h2>
                                                    </div>
                                                    <div class="col-2 text-right court-wrapper-icons d-none">
                                                        <i class="fas fa-times-circle"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label>Name</label>
                                                    <input type="text" name="court_name[]" class="form-control" placeholder="Name" required>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>Price</label>
                                                    <input type="number" name="court_price[]" class="form-control" placeholder="" required>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>No. of Players</label>
                                                    <input type="number" name="court_players[]" class="form-control" placeholder="" required>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label>Court Type</label>
                                                    <select name="court_type[]" class="form-control" required>
                                                        <option value="">Select Court</option>    
                                                        <option value="1">General Court</option>
                                                        <option value="2">Technical Court</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                            <div class="form-group">
                                                    <label>Court Type2</label>
                                                    <select name="court_type2[]" class="form-control" required>
                                                        <option value="">Select Court</option>    
                                                        <option value="1">Wooden Court</option>
                                                        <option value="2">Synthetic Court</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <textarea name="court_description[]" class="form-control" placeholder="Description" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label>Logo</label>
                                                    <input type="file" name="court_files[]" class="form-control" placeholder="" required>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group border-bottom">
                                                    <h3 class="font-weight-bold">b) Services</h3>
                                                </div>
                                            </div>
                                            @foreach($features as $feature)
                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <label>{{ $feature->name }}</label>
                                                        </div>
                                                        <div class="col-2 text-right">
                                                            <input type="checkbox" class="" name="{{ $feature->id }}" value="1">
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
                                                <div class="form-group border-top my-3"></div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group border-bottom">
                                                    <h3 class="font-weight-bold">c) Timing</h3>
                                                </div>
                                            </div>
                                            <div class="col-12 timing-wrapper">
                                                <div class="row timing-wrapper-item">
                                                    <div class="col-12">
                                                        <div class="form-group p-0">
                                                            <select name="court_datetime[][]" class="theme-selectpicker" multiple placeholder="Select Timing">
                                                                @foreach($timeslots as $timeslot)
                                                                    <option value={{ $timeslot->id }}>{{ date('G:i', strtotime($timeslot->slot_time)) }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Start Bulk Wrapper Form -->
                                            <div class="col-12">
                                                <div class="form-group pt-2 border-bottom border-top">
                                                    <div class="row">
                                                        <div class="col-11 pt-2">
                                                            <h6 class="font-weight-bold">d) Court Bulk Booking Available</h6>
                                                        </div>
                                                        <div class="col-1 text-right">
                                                            <label class="switch">
                                                                <input type="checkbox" class="court_bulking" name="court_bulk[]" value="0">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group bulk-wrapper-form" style="display:none;">
                                                    <div class="row">
                                                        <div class="col-11">
                                                            <div class="form-group">
                                                                <label>No. Of Players</label>
                                                                <input type="number" name="bulk_no_of_players[]" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        
                                                         <!-- Start Date Wrapper  -->
                                                        <div class="col-12 mt-0 bulk-date-wrapper-headings">
                                                            <div class="form-group m-0">
                                                                <p class="mb-1">Date:</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 bulk-date-wrapper">
                                                            <div class="row bulk-date-wrapper-item">
                                                                <div class="col-11">
                                                                    <div class="row form-group">
                                                                        <div class="col">
                                                                            <select class="form-control court_bulk_days" name="court_bulk_days[]">
                                                                                <option value="">Select Days</option>
                                                                                @foreach(range(1, 31) as $i)
                                                                                    <option value={{ $i }}>{{$i}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                        <div class="col">
                                                                            <select class="form-control court_bulk_days_label" name="court_bulk_days_label[]">
                                                                                <option value="">Select</option>
                                                                                <option value="days">Days</option>
                                                                                <option value="Months">Months</option>
                                                                                <option value="Year">Year</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-1 text-center">
                                                                    <div class="py-2">
                                                                        <span class="court-bulk-date-clone-icon">
                                                                            <i class="fas fa-plus-circle"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- End Date Wrapper  -->

                                                        <!-- Timing Wrapper  -->
                                                        <div class="col-12 mt-0 bulk-time-wrapper-headings">
                                                            <div class="form-group m-0">
                                                                <p class="mb-1">Timing:</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 bulk-timing-wrapper">
                                                            <div class="row bulk-timing-wrapper-item">
                                                                <div class="col-12">
                                                                    <div class="form-group p-0">
                                                                        <select na me="court_bulk_datetime[][]" class="theme-selectpicker" multiple placeholder="Select Bulk Timing">
                                                                            @foreach($timeslots as $timeslot)
                                                                                <option value={{ $timeslot->id }}>{{ date('G:i', strtotime($timeslot->slot_time)) }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- End Timing Wrapper  -->

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End ulk Wrapper Form -->

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer text-right">
                                <button type="button" class="btn btn-primary" id="stadium-form-submit">Submit</button>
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
    <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css" />
@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.js"></script>
    <script src="https://vitalets.github.io/combodate/combodate.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
    <script>
        $(document).ready(function () {
            var multipleCancelButton = new Choices('.theme-selectpicker', {
                removeItemButton: true,
                // maxItemCount:4,
                // searchResultLimit:4,
                // renderChoiceLimit:4
            });
            $('#theme-time-picker').combodate({
                firstItem: 'name', //show 'hour' and 'minute' string at first item of dropdown
                minuteStep: 1
            }); 
            $('#theme-bulk-time-picker').combodate({
                firstItem: 'name',
                minuteStep: 1
            });  
        });
    </script>
@endsection