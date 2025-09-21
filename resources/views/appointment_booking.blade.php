@extends('layouts.frontend')
@section('title', 'Appointment Booking')
@section('content')

<!-- Content Start -->
	<section class="content">
		<div class="container">
			<div class="row">
				<div class="col-md-10 offset-md-1">
					<div class="account-content" id="book-appointment-form">
						<div class="row align-items-center justify-content-center">
							<div class="col-md-7 col-lg-6 login-left">
								<img src="{{ asset('public/frontend/img/login-banner.png') }}" class="img-fluid" alt="Docucare Register">
							</div>
							<div class="col-md-12 col-lg-6 login-right">
								<div class="login-header">
									<h3>Book Appointment Form</h3>
								</div>
								<form action="">
									<div class="row">
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="text" class="form-control floating">
												<label class="focus-label">Firts Name</label>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="text" class="form-control floating">
												<label class="focus-label">Last Name</label>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="text" class="form-control floating">
												<label class="focus-label">Firts Name</label>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="email" class="form-control floating">
												<label class="focus-label">Email</label>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="text" class="form-control floating">
												<label class="focus-label">Doctor's Name</label>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="text" class="form-control floating">
												<label class="focus-label">Hospital's Name</label>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="number" class="form-control floating">
												<label class="focus-label">Mobile Number</label>
											</div>
										</div>	
										<div class="col-md-6">
											<div class="form-group form-focus">
												<input type="date" class="form-control floating">
												<label class="focus-label">Preferred Date & Time</label>
											</div>
										</div>
										<div class="col-md-12">
											<div class="form-group form-focus">
												<textarea class="form-control" rows="2" id="comment"></textarea>
												<label class="focus-label">Reason for the Appointment</label>
											</div>
										</div>	
										
										<button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Get an Appointment</button>
										
									</div>	
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ./ End of Content -->
	
@endsection
