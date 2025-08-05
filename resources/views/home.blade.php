@extends('template')
@section('title')
Home
@endsection
@section('home')
<div class="container py-5 border-top">
  <div class="row align-items-center">
    <!-- Left Column: Sell Section -->
    <div class="col-lg-7 mb-4 mb-lg-0">
      <h4 class="fw-bold mb-4">Sell your car your way</h4>
      <div class="d-flex align-items-start mb-3">
        <div class="icon-circle me-3">
          <img src="https://img.icons8.com/ios-filled/24/ffffff/laptop.png" />
        </div>
        <div>
          <p class="mb-1 fw-semibold">Get an offer online</p>
          <p class="mb-0 option-text">and quickly complete the transaction with a local dealer.</p>
        </div>
      </div>

      <div class="d-flex align-items-center mb-3">
        <div class="option-divider d-none d-md-block"></div>
        <span class="text-muted px-2">OR</span>
        <div class="option-divider d-none d-md-block"></div>
      </div>

      <div class="d-flex align-items-start mb-4">
        <div class="icon-circle me-3">
          <img src="https://img.icons8.com/ios-filled/24/ffffff/car.png" />
        </div>
        <div>
          <p class="mb-1 fw-semibold">List your car for free</p>
          <p class="mb-0 option-text">Set your own price and easily showcase your car on Cars.com.</p>
        </div>
      </div>

      <button class="btn btn-outline-dark btn-rounded">Get started</button>
    </div>

    <!-- Right Column with background image -->
    <div class="col-lg-5 position-relative bg-sell-box rounded-custom p-4">
      <p class="text-muted small mb-1">Sell feature</p>
      <h5 class="fw-bold">Sell your car today</h5>
      <p class="mb-4">List or get an offer online from local dealers. Fast, simple and safe.</p>
      <button class="btn btn-outline-dark btn-rounded">Sell now</button>

      <!-- Watermark-style background image -->
      <img src="{{ asset('image/for_home_page.png') }}"
        alt="Sell Illustration"
        class="position-absolute end-0 bottom-0 opacity-10"
        style="max-width: 120px; margin: 10px;">
    </div>
  </div>
</div>
<hr class="container">
<!-- Explore Cars + Brand Section -->
<div class="container py-5">
  <div class="row g-4">
    <!-- Card 1 -->
    <div class="col-md-7">
      <div class="p-4 d-flex flex-column flex-md-row align-items-center justify-content-between bg-light-blue rounded-custom">
        <div>
          <h5 class="fw-bold">Ready for a new ride?<br>Explore the latest vehicles</h5>
          <ul class="list-unstyled mt-3 mb-4">
            <li><span class="icon-check">✓</span> View latest models</li>
            <li><span class="icon-check">✓</span> Compare vehicles side-by-side</li>
            <li><span class="icon-check">✓</span> Discover award winning cars</li>
          </ul>
          <div class="d-flex gap-2">
            <button class="btn btn-dark btn-rounded">Research new cars ✨</button>
            <button class="btn btn-outline-dark btn-rounded">Compare cars ⇄</button>
          </div>
        </div>
        <div class="mt-4 mt-md-0">
          <img src="{{ asset('image/ready.png') }}" alt="Binoculars" class="img-fluid" style="max-height: 120px;">
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-5">
      <div class="p-4 bg-soft-gray rounded-custom position-relative h-100">
        <p class="text-muted small mb-1">Featured storefront</p>
        <h5 class="fw-bold">Hyundai</h5>
        <p class="mb-4">Hyundai is making a safer road for us all. Their SUVs and EVs have been recognized throughout the industry for their award-winning safety.</p>
        <button class="btn btn-outline-dark btn-rounded">About this brand</button>

        <!-- Watermark logo -->
        <!-- <img src="{{ asset('image/hyundai.png') }}" -->
        <!-- alt="Hyundai Logo"
             class="position-absolute end-0 bottom-0 opacity-10"
             style="max-width: 100px; margin: 10px;"> -->
      </div>
    </div>
  </div>
</div>
@endsection