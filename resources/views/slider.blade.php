
<div id="carSlider" class="carousel slide carousel-fade position-relative" data-bs-ride="carousel" data-bs-interval="3000">

  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carSlider" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carSlider" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carSlider" data-bs-slide-to="2"></button>
    <button type="button" data-bs-target="#carSlider" data-bs-slide-to="3"></button>
    <button type="button" data-bs-target="#carSlider" data-bs-slide-to="4"></button>
    <button type="button" data-bs-target="#carSlider" data-bs-slide-to="5"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('image/car (1).jpg') }}" class="d-block w-100" alt="Car 1">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('image/car (2).jpg') }}" class="d-block w-100" alt="Car 2">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('image/car (3).jpg') }}" class="d-block w-100" alt="Car 3">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('image/car (4).jpg') }}" class="d-block w-100" alt="Car 4">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('image/car (5).jpg') }}" class="d-block w-100" alt="Car 5">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('image/car (6).jpg') }}" class="d-block w-100" alt="Car 6">
    </div>
  </div>

  <!-- Arrows -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

  <!-- Overlay Content -->
  <div class="overlay-content">
    <div id="carName" class="car-name">Lamborghini Aventador</div>
    <a href="gallery" class="gallery-btn">View Gallery</a>
  </div>
</div>
<!-- Car Name Script -->
<script>

</script>