@extends('admin/layouts.backend')
@section('title', 'Edit Player')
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
                                <li class="breadcrumb-item active">Edit Player</li>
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
                            <h3 class="box-title">Edit Player</h3>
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
                        <form role="form" action="{{ route('dashboard.edit_player_action') }}" method="POST" enctype='multipart/form-data' id="player-form" class="position-relative">
                            @CSRF
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                        <label for="name">Name <span style="color:red;">*</span></label>
                                        <input type="hidden" name="userID" class="form-control @error('userID') is-invalid @enderror" id="userID" value="{{ $userInfo->id }}" required>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Name" value="{{ $userInfo->name }}" required>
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
                                            <input type="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Enter email" value="{{ $userInfo->email }}" readonly required>
                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="mobile_number">Mobile Number <span style="color:red;">*</span></label>
                                            <input type="text" name="mobile_number"
                                                class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number"
                                                placeholder="Mobile Number" value="{{ $userInfo->mobile_number }}" required>
                                            @error('mobile_number')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                
                                    {{--<div class="col-6">
                                        <div class="form-group">
                                            <label for="password">{{ __('Password') }} <span
                                                    style="color:red;">*</span></label>
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror" name="password"
                                                placeholder="Password" required autocomplete="new-password">
                                            @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>--}}
                                    {{--<div class="col-6">
                                        <div class="form-group">
                                            <label for="password-confirm">{{ __('Confirm Password') }} <span style="color:red;">*</span></label>
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" Placeholder="Confirm password" required autocomplete="new-password">
                                        </div>
                                    </div> --}}
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="gender">{{ __('Gender') }}
                                                <span style="color:red;"></span></label>
                                            <select id="gender" name="gender" class="form-control">
                                                @foreach ((config('constants.gender')) as $key => $gender)
                                                <option value="{{ $gender }}" @if($userInfo->gender == $gender) selected @endif>{{ $gender }}</option>
                                                @endforeach
                                            </select>
                                            @error('gender')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="category">{{ __('Category') }}    
                                                <span style="color:red;"></span>
                                            </label>
                                            <input id="category" type="text" class="form-control" name="category" Placeholder="Category" value="{{ $userInfo->category }}">
                                            @error('category')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="avatar">{{ __('Profile Picture') }} <span style="color:red;"></span></label>
                                            <input id="avatar" type="file"  class="form-control @error('avatar') is-invalid @enderror" name="avatar" placeholder="Profile Picture" data-prev="preview">
                                            @if($userInfo->avatar)
                                                <img src="{{ asset('uploads/') }}/{{ $userInfo->avatar }}" class="" id="preview" height="180"/>
                                            @endif
                                            @error('avatar')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="area">{{ __('Area') }}</label>
                                            <textarea name="area" id="area" class="form-control">{{ $userInfo->address }}</textarea>
                                            @error('avatar')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="country">{{ __('Country') }}
                                                <span style="color:red;"></span></label>
                                            <select id="country" name="country" class="form-control">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $key => $country)
                                                <option value={{ $country->id }} @if($userInfo->country_id == $country->id) selected @endif>{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('country')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="state">{{ __('State') }}   <span style="color:red;"></span>
                                            </label>
                                            <select id="state" name="state" class="form-control">
                                                @if($userInfo->state_id)
                                                    <option value={{ $userInfo->state_id }}>{{ $userInfo->stateName }}</option>
                                                @else
                                                    <option value="">Select State</option>
                                                @endif
                                            </select>
                                            <img id='loading' src="{{ asset('admin/images/Spinningarrows.gif') }}"/> 
                                            @error('state')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6" id="city-wrapper">
                                        <div class="form-group">
                                            <label for="city">{{ __('City') }}   <span style="color:red;"></span>
                                            </label>
                                            <select id="city" name="city" class="form-control">
                                                @if($userInfo->city_id)
                                                    <option value={{ $userInfo->city_id }}>{{ $userInfo->cityName }}</option>
                                                @else
                                                    <option value="">Select City</option>
                                                @endif
                                            </select>
                                            <img id='loading' src="{{ asset('admin/images/Spinningarrows.gif') }}"/> 
                                            @error('city')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Updated</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.box -->
                </div>
            </div>

        </div>
    </div>
</section>
@section('javascript')
    <script type="text/javascript">
        const xCsrfToken = "{{ csrf_token() }}";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': xCsrfToken
            }
        });
        $(document).ready(function() {
            $(document).on('change', '#country', function(){
                var countryID = $(this).val();
                $("#state").parent().find("#loading").fadeIn(300);
                $('#player-form').css({"opacity":".5"})
                $.ajax({
                    type : 'POST',
                    url : '{{ route('getState') }}',
                    data: {'countryID' : countryID}, 
                    success: function(response){ 
                        if(response){
                            var htmlOption = "";
                            htmlOption+="<option value=''>Select State</option>";
                            for(var i=0;i<response.length;i++){
                                htmlOption+="<option value='"+response[i]['id']+"'>"+response[i]['name']+"</option>";
                            }
                            $('#state').html(htmlOption);
                            $('#city').html("<option value=''>Select City</option>");
                        }
                        setTimeout(function(){
                            $("#state").parent().find("#loading").fadeOut(300);
                            $('#player-form').css({"opacity":"1"})
                        },500);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(JSON.stringify(jqXHR));
                        console.log("AJAX error: " + textStatus + ' : ' + errorThrown);
                        setTimeout(function(){
                            $$(this).find("#loading").fadeOut(300);
                            $('#player-form').css({"opacity":"1"})
                        },500);
                    }
                });
            });

            $(document).on('change', '#state', function(){
                var stateID = $(this).val();
                $("#city").parent().find("#loading").fadeIn(300);
                $('#player-form').css({"opacity":".5"})
                $.ajax({
                    type : 'POST',
                    url : '{{ route('getCity') }}',
                    data: {'stateID' : stateID}, 
                    success: function(response){ 
                        if(response){
                            var htmlOption = "";
                            htmlOption+="<option value=''>Select City</option>";
                            for(var i=0;i<response.length;i++){
                                htmlOption+="<option value='"+response[i]['id']+"'>"+response[i]['name']+"</option>";
                            }
                            if(stateID){
                                $("#city-wrapper").show();
                            }
                            $('#city').html(htmlOption);
                        }
                        setTimeout(function(){
                            $("#city").parent().find("#loading").fadeOut(300);
                            $('#player-form').css({"opacity":"1"})
                        },500);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(JSON.stringify(jqXHR));
                        console.log("AJAX error: " + textStatus + ' : ' + errorThrown);
                        setTimeout(function(){
                            $("#city").parent().find("#loading").fadeOut(300);
                            $('#player-form').css({"opacity":"1"})
                        },500);
                    }
                });
            });
        });
    </script>
@endsection
@endsection
