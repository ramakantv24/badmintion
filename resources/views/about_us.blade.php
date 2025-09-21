@extends('layouts.frontend')
@section('title', 'About Us')
@section('content')
<!-- Breadcrumb-bar Start -->
		<section class="breadcrumb-bar">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-12 col-12">
						<nav aria-label="breadcrumb" class="page-breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">About</li>
							</ol>
						</nav>
						<h2 class="breadcrumb-title">About</h2>
					</div>
				</div>
			</div>
		</section>
		<!-- ./ End of Breadcrumb-bar -->
<!-- Content Start -->
	<section class="content">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-sm-12 col-lg-6 col-xl-6 d-block d-md-block d-sm-block d-lg-none d-xl-none">
					<img src="{{ asset('public/frontend/img/doctors/doctor-08.jpg') }}" alt="" class="mx-auto d-block w-100 img-fluid mb-3" />
				</div>
				<div class="col-md-12 col-sm-12 col-lg-6 col-xl-6">
					<div class="section-header mb-2">
						<h2>About Older Adult</h2>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In porta luctus est interdum pretium. Fusce id tortor fringilla, suscipit turpis ac, varius ex. Cras vel metus ligula. Nam enim ligula, bibendum a iaculis ut, cursus id augue. Proin vitae purus id tortor vehicula scelerisque non in libero.</p>
					</div>
					<div class="row">
						<div class="col-md-6 col-sm-6 col-lg-12 col-xl-12">
							<div class="aboutBox">
								<div class="icon">
									<i class="fas fa-user-md"></i>
								</div>
								<div class="aboutcontent">
									<h6>Experted Doctors</h6>
									<p>Cras vel metus ligula. Nam enim ligula</p>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-sm-6 col-lg-12 col-xl-12">
							<div class="aboutBox">
								<div class="icon">
									<i class="fas fa-clinic-medical"></i>
								</div>
								<div class="aboutcontent">
									<h6>Healthy Environment</h6>
									<p>Cras vel metus ligula. Nam enim ligula</p>
								</div>
							</div>
						</div>
					</div>		
				</div>
				<div class="col-md-12 col-sm-12 col-lg-6 col-xl-6 d-none d-md-none d-sm-none d-lg-block d-xl-block">
					<img src="{{ asset('public/frontend/img/doctors/doctor-08.jpg')}}" alt="" class="mx-auto d-block w-100 img-fluid" />
				</div>
			</div>			
		</div>
	</section>
	<!-- ./ End of Content -->
	<!-- Section-doctor Start -->
	<section class="section banner1 py-4" style="background: url( {{ asset('public/frontend/img/banner-bg.jpg')}});">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-sm-12 col-lg-9 col-xl-9">
					<p class="text-white m-0">We Are All Ready For Your Requests, Just Make Appointment</p>
					<h2 class="text-white m-0">Don't Hesitate To Be In Touch</h2>
				</div>
				<div class="col-md-12 col-sm-12 col-lg-3 col-xl-3">
					<a href="" class="btn btn-primary">Make Appointment</a>
				</div>
			</div>
		</div>
	</section>		
	<!-- Section-doctor Start -->
	<section class="section py-5">
		<div class="container">
			<div class="row">
				<div class="col-md-10 offset-md-1">
					<div class="section-header text-center">
						<h2>Book Our Doctor</h2>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis dignissim. Aenean vitae metus in augue pretium ultrices. Duis dictum eget dolor vel blandit. </p>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="doctor-slider slider">
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-01.jpg')}}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="">Diedra Spangler</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MDS - Periodontology and Oral Implantology, BDS</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<span class="d-inline-block average-rating">(17)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Florida, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $300 - $1000 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-02.jpg') }}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="">Kalen Chavez</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">BDS, MDS - Oral & Maxillofacial Surgery</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(35)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Newyork, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $50 - $300 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-03.jpg') }}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="">Bedeelia Elliott</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MBBS, MD - General Medicine, DNB - Cardiology</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(27)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Georgia, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $100 - $400 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-04.jpg') }}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="">Alyxandra Foster</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MBBS, MS - General Surgery, MCh - Urology</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(4)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Louisiana, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $150 - $250 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-05.jpg') }}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="">Jefferey Candelaria</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MBBS, MD - Ophthalmology, DNB - Ophthalmology</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(66)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Michigan, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $50 - $700 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-06.jpg') }}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="doctor-profile.html">Cerys Fleming</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MS - Orthopaedics, MBBS, M.Ch - Orthopaedics</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(52)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Texas, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $100 - $500 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-07.jpg') }}">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="">Bronya Mcclain</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MBBS, MD - General Medicine, DM - Neurology</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(43)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> Kansas, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $100 - $1000 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
						<div class="profile-widget">
							<div class="doc-img">
								<a href="">
									<img class="img-fluid" alt="User Image" src="{{ asset('public/frontend/img/doctors/doctor-08.jpg') })">
								</a>
								<a href="" class="fav-btn"> <i class="far fa-bookmark"></i>
								</a>
							</div>
							<div class="pro-content">
								<h3 class="title">
							 <a href="doctor-profile.html">Selestine Farmer</a>
							 <i class="fas fa-check-circle verified"></i>
						  </h3>
								<p class="speciality">MBBS, MD - Dermatology , Venereology & Lepros</p>
								<div class="rating"> <i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star filled"></i>
									<i class="fas fa-star"></i>
									<span class="d-inline-block average-rating">(49)</span>
								</div>
								<ul class="available-info">
									<li> <i class="fas fa-map-marker-alt"></i> California, USA</li>
									<li> <i class="far fa-clock"></i> Available on Fri, 22 Mar</li>
									<li> <i class="far fa-money-bill-alt"></i> $100 - $400 <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
									</li>
								</ul>
								<div class="row row-sm">
									<div class="col-6"> <a href="" class="btn view-btn">View Profile</a>
									</div>
									<div class="col-6"> <a href="" class="btn book-btn">Book Now</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ./ End of Section-doctor -->
@endsection
