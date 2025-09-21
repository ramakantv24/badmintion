@extends('admin/layouts.backend')
@section('title', 'Order Details')
@section('content')
<section id="content-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="content-header">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="content-title">Dashboard <small class="gray-txt">Control panel</small></h2>
                    </div>
                    <div class="col-md-6">
                        <div class="page-header-breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ asset('admin/dashboard') }}" data-abc="true">
                                        <i class="fas fa-tachometer-alt"></i> Home
                                    </a>
                                </li>
                                <li class="breadcrumb-item active"><a href="{{ asset('admin/orders') }}"
                                        data-abc="true">Orders</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-lg-12">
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
                    <div class="card">
                        <div class="card-header d-flex py-3">
                            <h2 class="card-title mb-0 col">
                                <strong>Order Details</strong>
                            </h2>
                                <!-- <img src="{{ asset('public/frontend/images/dcar.png') }}" width="40" /> -->
                        </div>
                        <div class="card-body">
                            <div class="ordered-card shadow p-4">
                                <div class="first d-flex justify-content-between align-items-center mb-3">
                                    <div class="info">
                                        <span class="d-block name h3">Thank you,
                                            <strong>{{ $orderData->billing_first_name." ".$orderData->billing_last_name }}</strong>
                                        </span>
                                        <span class="d-block new mb-1">Order - #{{ $orderData->id }}</span>
                                        
                                        <span class="d-block new mb-1">Order Date - {{ date('d M Y', strtotime($orderData->created_at )) }}</span>
                                    </div>
                                </div>

                                <hr>
                                <div class="text Billing-card">
                                    <h5 class="card-title mb-0 font-weight-bold">Stadium Info</h5>
                                    <hr />
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Stadium Name : </label>
                                        {{ $orderData->stadiumName }}
                                    </span>
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Court Name : </label>
                                        {{ $orderData->courtName }}
                                    </span>
                                </div>
                                <hr />
                                <div class="text Billing-card">
                                    <h5 class="card-title mb-0 font-weight-bold">Booking Info</h5>
                                    <hr />
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Booking Price : </label> ${{ $orderData->amount }}
                                    </span>
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">No Of Players : </label>
                                        {{ $orderData->no_of_players }} Players
                                    </span>
                                    @if($orderData->booking_type == 1)
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Booking Date : </label>
                                        <span class="btn btn-primary px-2 ml-2">
                                            @if( date('d M Y,', strtotime($orderData->start_date )) == date('d M Y,',
                                            strtotime($orderData->end_date )))
                                                {{ date('d M Y', strtotime($orderData->start_date )) }} 
                                            @else 
                                            {{ date('d M Y', strtotime($orderData->start_date )) }} - {{ date('d M Y', strtotime($orderData->end_date )) }} 
                                            @endif
                                        </span>
                                    </span>
                                    @else
                                    <span class="d-block new mb-1">Comming Soon!</span>
                                    @endif

                                    @if($orderData->booking_type == 1)
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Booking Timing : </label>
                                        <!-- {{ date('d M Y, h:i a', strtotime($orderData->start_date )) }} - {{ date('d M Y, h:i a', strtotime($orderData->end_date )) }} -->
                                        <span class="btn btn-primary px-2 ml-2">
                                            {{ date('h:i a', strtotime($orderData->start_date )) }} -
                                            {{ date('h:i a', strtotime($orderData->end_date )) }}
                                        </span>
                                    </span>
                                    @else
                                    <span class="d-block new mb-1">Comming Soon!</span>
                                    @endif
                                </div>
                                <hr />
                                <div class="text Billing-card">
                                    <h5 class="card-title mb-0 font-weight-bold">Billing Details</h5>
                                    <hr />
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Name : </label>
                                        {{ $orderData->billing_first_name." ".$orderData->billing_last_name }}
                                    </span>
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Email : </label>
                                        {{ $orderData->billing_email }}
                                    </span>
                                    <span class="d-block new mb-1">
                                        <label class="font-weight-bold">Address : </label>
                                        {{ $orderData->billing_address }}
                                    </span>
                                    <span class="d-block address mb-1">
                                        <label class="font-weight-bold">State : </label>
                                        {{ $orderData->billing_state }}
                                    </span>
                                    <span class="d-block address mb-1">
                                        <label class="font-weight-bold">Payment Status : </label>
                                        {{ ($orderData->paymentStatus == 1) ?  'Done'  : 'Pending' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection