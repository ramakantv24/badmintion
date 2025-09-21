@extends('player/layouts.layout')
@section('title', 'Orders')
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
                    <table id="example" class="stadium-form table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Court Name</th>
                                <th>Stadium Name</th>
                                <th>Amount</th>
                                <th>Is Bulk Booking</th>
                                <th>Total No Of Players</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($orderData))
                            @foreach($orderData as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->courtName }}</td>
                                <td>{{ $order->stadiumName }}</td>
                                <td>{{ $order->amount }}</td>
                                <td>
                                    <label class="switch" id="switch">
                                        @if($order->booking_type==1)
                                            <input type="checkbox" checked>
                                            <span class="slider round"></span>
                                        @else
                                            <input type="checkbox">
                                            <span class="slider round"></span>
                                        @endif
                                    </label>
                                </td>
                                <td>{{ $order->no_of_players }} Players</td>
                                <td>
                                    <a href="{{ url('/player/orders/') }}/{{ base64_encode($order->id) }}"><button type="button" class="btn btn-success">Details</button></a> 
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection