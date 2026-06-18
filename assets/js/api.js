let map;
let marker;

// Initialize Google Map
function initMap() {
  // Default location: Kathmandu, Nepal
  const defaultLocation = { lat: 27.7172, lng: 85.3240 };
  map = new google.maps.Map(document.getElementById("map"), {
    zoom: 10,
    center: defaultLocation,
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    styles: [
      {
        featureType: "all",
        elementType: "geometry.fill",
        stylers: [{ weight: "2.00" }]
      }
    ]
  });

  marker = new google.maps.Marker({
    position: defaultLocation,
    map: map,
    title: "Weather Location"
  });

  // Load default weather
  getWeather('Kathmandu');
}

// Get weather data
async function getWeather(city) {
  const weatherResult = document.getElementById('weatherResult');
  const weatherLoading = document.getElementById('weatherLoading');
  weatherLoading.classList.remove('d-none');
  weatherResult.innerHTML = '';

  try {
    const response = await fetch(`api/weather.php?city=${encodeURIComponent(city)}`);
    const data = await response.json();
    weatherLoading.classList.add('d-none');

    if (data.success) {
      displayWeather(data.data);
      updateMapLocation(data.data.coordinates.lat, data.data.coordinates.lon, data.data.city);
    } else {
      weatherResult.innerHTML = `
        <div class="error-message">
          <i class="fas fa-exclamation-triangle"></i>
          Error: ${data.message}
        </div>`;
    }
  } catch (error) {
    weatherLoading.classList.add('d-none');
    weatherResult.innerHTML = `
      <div class="error-message">
        <i class="fas fa-exclamation-triangle"></i>
        Error: Failed to fetch weather data
      </div>`;
  }
}

// Get weather by coordinates
async function getWeatherByCoords(lat, lon) {
  const weatherResult = document.getElementById('weatherResult');
  const weatherLoading = document.getElementById('weatherLoading');
  weatherLoading.classList.remove('d-none');
  weatherResult.innerHTML = '';

  try {
    const response = await fetch(`api/weather.php?lat=${lat}&lon=${lon}`);
    const data = await response.json();
    weatherLoading.classList.add('d-none');

    if (data.success) {
      displayWeather(data.data);
      updateMapLocation(lat, lon, data.data.city);
    } else {
      weatherResult.innerHTML = `
        <div class="error-message">
          <i class="fas fa-exclamation-triangle"></i>
          Error: ${data.message}
        </div>`;
    }
  } catch (error) {
    weatherLoading.classList.add('d-none');
    weatherResult.innerHTML = `
      <div class="error-message">
        <i class="fas fa-exclamation-triangle"></i>
        Error: Failed to fetch weather data
      </div>`;
  }
}

// Display weather information
function displayWeather(weather) {
  const weatherResult = document.getElementById('weatherResult');
  weatherResult.innerHTML = `
    <div class="weather-card">
      <div class="text-center">
        <img src="https://openweathermap.org/img/wn/${weather.icon}@2x.png" alt="${weather.description}" class="weather-icon">
        <h3>${weather.city}, ${weather.country}</h3>
        <div class="temperature">${Math.round(weather.temperature)}°C</div>
        <div class="weather-description">${weather.description}</div>
      </div>
      <div class="weather-details">
        <div class="weather-detail-item">
          <i class="fas fa-tint"></i>
          <div>Humidity</div>
          <div><strong>${weather.humidity}%</strong></div>
        </div>
        <div class="weather-detail-item">
          <i class="fas fa-thermometer-half"></i>
          <div>Pressure</div>
          <div><strong>${weather.pressure} hPa</strong></div>
        </div>
        <div class="weather-detail-item">
          <i class="fas fa-wind"></i>
          <div>Wind Speed</div>
          <div><strong>${weather.wind_speed} m/s</strong></div>
        </div>
      </div>
    </div>`;
}

// Update map location
function updateMapLocation(lat, lon, cityName) {
  if (map && marker) {
    const location = { lat: parseFloat(lat), lng: parseFloat(lon) };
    map.setCenter(location);
    marker.setPosition(location);
    marker.setTitle(`Weather in ${cityName}`);

    const infoWindow = new google.maps.InfoWindow({
      content: `<div style="padding: 10px;"><strong>${cityName}</strong><br>Weather Location</div>`
    });

    marker.addListener('click', () => {
      infoWindow.open(map, marker);
    });
  }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function () {
  // Weather form submission
  document.getElementById('weatherForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const city = document.getElementById('cityInput').value.trim();
    if (city) {
      getWeather(city);
    }
  });

  // Location button
  document.getElementById('locationBtn').addEventListener('click', function () {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        function (position) {
          const lat = position.coords.latitude;
          const lon = position.coords.longitude;
          getWeatherByCoords(lat, lon);
        },
        function (error) {
          alert('Error getting location: ' + error.message);
        }
      );
    } else {
      alert('Geolocation is not supported by this browser.');
    }
  });
});
