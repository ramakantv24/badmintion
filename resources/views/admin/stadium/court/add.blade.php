@extends('admin/layouts.backend')
@section('title', 'Add Court')
@section('content')
<section id="content-wrapper">
    <div class="row ">
        <div class="col-12 court-wrapper">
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
                                <li class="breadcrumb-item">
                                    Court
                                </li>
                                <li class="breadcrumb-item active">Add Court
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Add Court</h3>
                </div>
            </div>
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
            <form role="form" action="{{ asset('admin/add_court_action') }}" method="POST"
                enctype='multipart/form-data' class="stadium-form">
                @CSRF
                <div class="court-box court-wrapper-item row stadium-form" id="court-wrapper-item">
                    <div class="col-12 border-bottom my-3">
                        <div class="row">
                            <div class="col-10 form-group">
                                <h2 class="font-weight-bold court-wrapper-headings">Court Information</h2>
                            </div>
                            <div class="col-2 text-right court-wrapper-icons d-none">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="stadiumID">Stadium</label>
                            <select id="stadiumID" name="stadiumID" class="form-control theme-dropdown" required>
                                <option value="">Select Stadium</option>
                                @foreach($stadiums as $stadium)
                                <option value={{ $stadium->id }}>{{ $stadium->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="court_name">Name</label>
                            <input type="text" name="court_name" class="form-control" placeholder="Name" id="court_name" required>
                        </div>
                    </div>
                    {{--<div class="col-6">
                        <div class="form-group">
                            <label for="court_price">Price</label>
                            <input type="number" name="court_price" class="form-control" placeholder="" id="court_price" required>
                        </div>
                    </div>--}}
                    <div class="col-6">
                        <div class="form-group">
                            <label for="court_type">Court Type</label>
                            <select id="court_type" name="court_type" class="form-control theme-dropdown" required>
                                <option value="">Select Court</option>
                                <@foreach($courtTypeList as $courtType)
                                    <option value="{{ $courtType->id }}">{{ $courtType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label for="court_description">Description</label>
                            <textarea name="court_description" class="form-control" placeholder="Description" id="court_description"></textarea>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="court_description">Extra price Per Hours</label>
                            <input type="number" class="form-control" name="extra_price_per_hours" min="0">
                            <input type="hidden" class="form-control" name="max_no_of_players" value="4">
                        </div>
                    </div>
                    <div class="col-6 pt-2">
                       <div class="row">
                        <!-- <div class="col-2 text-right mt-3 pt-1">
                            <label class="switch">
                                <input type="checkbox" class="is_technical_court" name="is_technical_court" value="1">
                                <span class="slider round"></span>
                            </label>
                        </div> -->
                        <div class="form-group col-10 mt-3 pt-2">
                            <input type="checkbox" class="is_technical_court" name="is_technical_court" value="1" id="is_technical_court">
                            <label for="is_technical_court">Is Technical Court ?</label>
                        </div>
                       </div>
                    </div>
                    <div class="col-12">
                        <div class="stadium-gallery-container pt-0">
                            <fieldset class="form-group">
                                <label for="pro-image">Upload Galleries</label>
                                <input type="file" id="pro-image" class="form-control" onclick="$('#pro-image').click()" name="court_galleries[]" multiple />
                            </fieldset>
                            <div class="preview-images-zone" style="display:none;">
                                <div class="col-12 h5 p-0">Galleries</div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Start Time Wrapper  -->
                    <div class="col-12 mt-0 court-time-wrapper-headings mt-2">
                        <div class="form-group m-0">
                            <p class="mb-1">Timing</p>
                        </div>
                    </div>
                    <div class="col-12 court-time-wrapper">
                        <div class="row court-time-wrapper-item">
                            <div class="col-11">
                                <div class="row form-group">
                                    <div class="col-sm-6 col-lg-4 col-md-6">
                                        <select name="court_timing[start_timing][]" class="form-control theme-dropdown court_bulk_start_timing" placeholder="Select Start Timing">
                                            <option value="">Select Start Time</option>
                                            @for($i = 0; $i <= 23; $i++)
                                                <option value='{{ date("Y-m-d H:i:s", strtotime("$i:00")) }}'>{{ date("H:i A", strtotime("$i:00")) }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-lg-4 col-md-6">
                                        <select name="court_timing[end_timing][]" class="form-control theme-dropdown court_bulk_start_timing" placeholder="Select End Timing">
                                            <option value="">Select End Time</option>
                                            @for($i = 0; $i <= 23; $i++)
                                                <option value='{{ date("Y-m-d H:i:s", strtotime("$i:00")) }}'>{{ date("H:i A", strtotime("$i:00")) }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-lg-4 col-md-6">
                                        <div class="form-group p-0">
                                            <input type="number" name="court_timing[price][]" class="form-control theme-dropdown" placeholder="Price" min="0"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-1 text-center">
                                <div class="py-3">
                                    <span class="court-time-clone-icon">
                                        <i class="fas fa-plus-circle"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Time Wrapper  -->

                    <!-- Start Bulk Wrapper Form -->
                    <div class="col-12">
                        <div class="form-group pt-2 border-bottom border-top">
                            <div class="row">
                                <div class="col-11 pt-2">
                                    <h6 class="font-weight-bold">d) Court Bulk Booking Available</h6>
                                </div>
                                <div class="col-1 text-right">
                                    <label class="switch">
                                        <input type="checkbox" class="court_bulking" name="is_court_bulk" value="0">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group bulk-wrapper-form" style="display:none;">
                            <div class="row">
                                <!-- Start Date Wrapper  -->
                                <div class="col-12 bulk-date-wrapper">
                                    <div class="row bulk-date-wrapper-item border-bottom my-2">
                                        <div class="col-12 bulk-date-wrapper-headings">
                                            <div class="form-group m-0">
                                                <p class="mb-1">Date:</p>
                                            </div>
                                        </div>
                                        <div class="col-11">
                                            <div class="row form-group">
                                                <div class="col">
                                                    <select class="form-control court_bulk_days theme-dropdown"
                                                        name="court_bulk[court_bulk_days][]">
                                                        <option value="">Select Days</option>
                                                        @foreach(range(1, 31) as $i)
                                                        <option value={{ $i }}>{{$i}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col">
                                                    <select class="form-control court_bulk_days_label theme-dropdown"
                                                        name="court_bulk[court_bulk_days_label][]">
                                                        <option value="">Select</option>
                                                        <option value="Days">Days</option>
                                                        <option value="Months">Months</option>
                                                        <option value="Year">Year</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <!-- Timing Wrapper  -->
                                            <div class="col-12 d-none d-lg-block">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <label>Start Time</label>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <label>End Time</label>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <label>Timing Label</label>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <label>Price</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 bulk-timing-wrapper">
                                                <div class="row bulk-timing-wrapper-item">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <div class="form-group p-0">
                                                                    <select class="form-control theme-dropdown court_bulk_start_timing" placeholder="Select Start Timing">
                                                                    @for($i = 0; $i <= 23; $i++)
                                                                        <option data-val='{{ date("Y-m-d H:i:s", strtotime("$i:00")) }}' value='{{ date("H:i A", strtotime("$i:00")) }}'>{{ date("H:i A", strtotime("$i:00")) }}</option>
                                                                    @endfor
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <div class="form-group p-0">
                                                                    <select class="form-control theme-dropdown court_bulk_end_timing" placeholder="Select End Timing">
                                                                    @for($i = 0; $i <= 23; $i++)
                                                                        <option data-val='{{ date("Y-m-d H:i:s", strtotime("$i:00")) }}' value='{{ date("H:i A", strtotime("$i:00")) }}'>{{ date("H:i A", strtotime("$i:00")) }}</option>
                                                                    @endfor
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <div class="form-group p-0">
                                                                    <select class="form-control theme-dropdown court_bulk_timing_label" placeholder="Select Timing Label">
                                                                        <option value="">Select</option>    
                                                                        <option value="Morning">Morning</option>
                                                                        <option value="Day">Day</option>
                                                                        <option value="Evening">Evening</option>
                                                                        <option value="Night">Night</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3 col-md-4">
                                                                <div class="form-group p-0">
                                                                    <input type="number" class="form-control court_bulk_timing_price" placeholder="Price" min="0"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="py-3 time-clone">
                                                        <span class="court-bulk-date-time-clone-icon">
                                                            <i class="fas fa-plus-circle"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Timing Wrapper  -->
                                            </div>
                                        </div>
                                        <div class="col-1 text-center">
                                            <div class="py-3">
                                                <span class="court-bulk-date-clone-icon">
                                                    <i class="fas fa-plus-circle"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Date Wrapper  -->
                            </div>
                        </div>
                    </div>
                    <!-- End bulk Wrapper Form -->
                    <div class="col-12 box-footer text-right">
                        <input type="hidden" id="court_bulk_timing_data" class="form-control" name="court_bulk_timing_data" />
                        <button type="submit" class="btn btn-primary" id="stadium-form-submit">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.css" rel="stylesheet"/>
<link href="http://jonthornton.github.io/jquery-timepicker/jquery.timepicker.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection
@section('javascript')
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="http://jonthornton.github.io/jquery-timepicker/jquery.timepicker.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
$(document).ready(function() {
    var multipleCancelButton = new Choices('.theme-selectpicker', {
        removeItemButton: true,
        // maxItemCount:4,
        // searchResultLimit:4,
        // renderChoiceLimit:4
    });
});
$(function() {
  $('#start').timepicker();
  $('#end').timepicker();

  function timeToInt(time) {
    var arr = time.match(/^(0?[1-9]|1[012]):([0-5][0-9])([APap][mM])$/);
    if (arr == null) return -1;

    if (arr[3].toUpperCase() == 'PM') {
      arr[1] = parseInt(arr[1]) + 12;
    }
    return parseInt(arr[1]*100) + parseInt(arr[2]);
  }

  function checkDates() {
    if (($('#start').val() == '') || ($('#end').val() == '')) return;

    var start = timeToInt($('#start').val());
    var end = timeToInt($('#end').val());

    if ((start == -1) || (end == -1)) {
      alert("Start or end time it's not valid");
    }

    if (start > end) {
      alert('Start time should be lower than end time');
    }

  }

  $('#start').on('change', checkDates);
  $('#end').on('change', checkDates);
});
</script>
@endsection