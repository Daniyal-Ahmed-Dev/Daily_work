  const carNames = [
    'Lamborghini Aventador',
    'Bugatti Chiron',
    'Ferrari 488 GTB',
    'Koenigsegg Jesko',
    'Porsche 911 Turbo S',
    'Aston Martin DB11'
  ];

  const carNameElement = document.getElementById('carName');
  const carouselElement = document.getElementById('carSlider');

  carouselElement.addEventListener('slid.bs.carousel', function (e) {
    const index = e.to;
    carNameElement.textContent = carNames[index];
  });