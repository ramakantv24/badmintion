@extends('admin/layouts.backend')
@section('title', 'Stadium Courts')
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
									<li class="breadcrumb-item active">
                                        <a href="{{ asset('admin/stadium') }}" data-abc="true">Stadium</a>
                                    </li>
                                    <li class="breadcrumb-item active">Courts</li>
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
						
						<div class="col-md-2 offset-md-10 text-right mb-4">
							<a href="{{ url('/admin/courts/add-court') }}" class="btn btn-lg btn-primary">
							<i class="fas fa-plus"></i> {{__('Add Court') }}</a>
						</div>
						<table id="court_table" class="table table-striped table-responsive-sm border themeTable" style="width:100%">
							<thead>
								<tr>
									<th data-orderable="false">#</th>
                                    <th>Name</th>
									<th>Date</th>
									<th data-orderable="false">Action</th>

                                    <th>Stadium Name</th>
                                    <th>Court Type</th>
                                    <th>Technical court</th>
                                    <th>Court Description</th>
                                    <th>Court Timing</th>
                                    <th>iSCourtBulk</th>
                                    <th>Bulk Days</th>
								</tr>
							</thead>
							<tbody>
							   @if(isset($courts))
								    @foreach($courts as $court)
										<tr>
                                            <td class="details-control"></td>
											<td>{{ $court->name }}</td>
											<td>{{ date('d M Y, h:i a', strtotime($court->created_at )) }}</td>
											<td>
                                                <!-- <a href="{{ url('/admin/stadium/edit') }}/{{ base64_encode($court->id) }}" class="btn btn-primary">
													<i class="fas fa-edit"></i>
												</a> 
												<a href="{{ url('/admin/stadium/delete') }}/{{ $court->id }}" onclick="return validateDelete(this);">
													<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>
												</a> -->
                                            </td>
                                            <td>{{ $court->stadiumName }}</td>
                                            <td>{{ $court->courtType }}</td>
                                            <td>{{ $court->isTechnicalCourt }}</td>
                                            <td>{{ $court->description }}</td>
                                            <td>{{ json_encode($court->court_timing) }}</td>
                                            <td>{{ $court->is_bulk }}</td>
                                            <td>{{ json_encode($court->bulk_duartion) }}</td>
										</tr>
									@endforeach
								@endif
							</tbody>
						</table>
						<script>
						  function validateDelete(){ 
							var confirms = confirm('Do you want to delete ?.');
							if(confirms==false){
								return false;
							}
						  }
						</script>
					</div>		
				</div>
					
			</div>
		</div>
	</section>
@endsection
