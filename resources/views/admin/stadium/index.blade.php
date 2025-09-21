@extends('admin/layouts.backend')
@section('title', 'Stadium')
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
									<li class="breadcrumb-item active"><a href="{{ asset('admin/stadium') }}" data-abc="true">Stadium</a>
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
						
						<div class="col-md-2 offset-md-10 text-right mb-4">
							<a href="{{ url('/admin/add-stadium') }}" class="btn btn-lg btn-primary">
							<i class="fas fa-plus"></i> {{__('Add Stadium') }}</a>
						</div>
						<table id="example" class="table table-striped table-bordered theme-table" style="width:100%">
							<thead>
								<tr>
									<th>Name</th>
									<th>No. Of Court</th>
									<th>Services</th>
									<th>Date</th>
									<th data-orderable="false">Status</th>
									<th data-orderable="false">Action</th>
								</tr>
							</thead>
							<tbody>
							   @if(isset($stadiums))
								    @foreach($stadiums as $stadium)
										<tr>
											<td with="180">
												<div class="media">
													<div class="media-body">
														@if(isset($stadium->avatar))
															<img class="img-fluid" src="{{ asset('public/uploads') }}/{{ $stadium->avatar }}" height="60">
														@else
															<div class="shortName">{{ Helper::getShortName($stadium->name) }}</div>
														@endif
														<div class="label">{{ $stadium->name }}</div>
													</div>
												</div>
											</td>
											<td>{{ $stadium->no_of_courts }} Courts</td>
											<td>
												<ol type="I">
													@foreach($stadium->features as $service)
														<li>{{ $service->featureName }}</li>
													@endforeach
												</ol>
											</td>
											<td>{{ date('d M Y, h:i a', strtotime($stadium->created_at )) }}</td>
											<td>
												<label class="switch" id="switch">
													@if($stadium->status==1)
														<input type="checkbox" class="status" name="status" id="{{ $stadium->id }}" data-status="{{ $stadium->status }}" checked>
														<span class="slider round"></span>
													@else
														<input type="checkbox" class="status" name="status" id="{{ $stadium->id }}" data-status="{{ $stadium->status }}">
														<span class="slider round"></span>
													@endif
												</label>
											</td>
											<td>
												<a href="{{ url('/admin/stadium') }}/{{ base64_encode($stadium->id) }}/courts" class="btn btn-primary">
													<i class="fas fa-list"></i>
												</a>
                                                <a href="{{ url('/admin/stadium/edit') }}/{{ base64_encode($stadium->id) }}" class="btn btn-primary">
													<i class="fas fa-edit"></i>
												</a> 
												<a href="{{ url('/admin/stadium/delete') }}/{{ $stadium->id }}" onclick="return validateDelete(this);">
													<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>
												</a>
                                            </td>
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
	@section('javascript')
<script type="text/javascript">
    const xCsrfToken = "{{ csrf_token() }}";
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': xCsrfToken
        }
    });
    $(document).ready(function() {
        $(document).on('change', '#switch input', function(){
            let id = $(this).attr('id');
            let status = $(this).attr('data-status');
            let data = {
                'id' : id,
                'status' : (status == '1') ? 0 : 1,
                'type'  : 3
            }
            $.ajax({
                type : 'POST',
                url : '{{ route('updateStatus') }}',
                data: data, 
                success: function(response){ 
                    if(response){
                        $(this).attr('data-status',(status == '1') ? 0 : 1);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log("AJAX error: " + textStatus + ' : ' + errorThrown);
                }
            });
        })
    });
    </script>
@endsection
@endsection
