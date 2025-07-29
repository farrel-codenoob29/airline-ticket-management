// ===================
// Daftar Negara & Kota
// ===================
const countriesCities = {
  "Afghanistan": [
    "Kabul",
    "Kandahar",
    "Herat",
    "Mazar-i-Sharif"
  ],
  "Argentina": [
    "Buenos Aires",
    "C\u00f3rdoba",
    "Rosario",
    "Mendoza"
  ],
  "Australia": [
    "Sydney",
    "Melbourne",
    "Brisbane",
    "Perth"
  ],
  "Brazil": [
    "S\u00e3o Paulo",
    "Rio de Janeiro",
    "Bras\u00edlia",
    "Salvador"
  ],
  "Canada": [
    "Toronto",
    "Vancouver",
    "Montreal",
    "Calgary"
  ],
  "China": [
    "Beijing",
    "Shanghai",
    "Guangzhou",
    "Shenzhen"
  ],
  "Egypt": [
    "Cairo",
    "Alexandria",
    "Giza",
    "Shubra El Kheima"
  ],
  "France": [
    "Paris",
    "Marseille",
    "Lyon",
    "Toulouse"
  ],
  "Germany": [
    "Berlin",
    "Hamburg",
    "Munich",
    "Cologne"
  ],
  "India": [
    "New Delhi",
    "Mumbai",
    "Bangalore",
    "Hyderabad"
  ],
  "Indonesia": [
    "Jakarta",
    "Surabaya",
    "Bandung",
    "Medan",
    "Yogyakarta",
    "Semarang",
    "Balikpapan"
  ],
  "Italy": [
    "Rome",
    "Milan",
    "Naples",
    "Turin"
  ],
  "Japan": [
    "Tokyo",
    "Osaka",
    "Yokohama",
    "Nagoya"
  ],
  "Malaysia": [
    "Kuala Lumpur",
    "George Town",
    "Johor Bahru",
    "Kuching"
  ],
  "Mexico": [
    "Mexico City",
    "Guadalajara",
    "Monterrey",
    "Puebla"
  ],
  "Netherlands": [
    "Amsterdam",
    "Rotterdam",
    "The Hague",
    "Utrecht"
  ],
  "Nigeria": [
    "Lagos",
    "Abuja",
    "Kano",
    "Ibadan"
  ],
  "Pakistan": [
    "Karachi",
    "Lahore",
    "Islamabad",
    "Rawalpindi"
  ],
  "Philippines": [
    "Manila",
    "Quezon City",
    "Davao City",
    "Cebu City"
  ],
  "Russia": [
    "Moscow",
    "Saint Petersburg",
    "Novosibirsk",
    "Yekaterinburg"
  ],
  "Saudi Arabia": [
    "Riyadh",
    "Jeddah",
    "Mecca",
    "Medina"
  ],
  "Singapore": [
    "Singapore"
  ],
  "South Africa": [
    "Johannesburg",
    "Cape Town",
    "Durban",
    "Pretoria"
  ],
  "South Korea": [
    "Seoul",
    "Busan",
    "Incheon",
    "Daegu"
  ],
  "Spain": [
    "Madrid",
    "Barcelona",
    "Valencia",
    "Seville"
  ],
  "Thailand": [
    "Bangkok",
    "Chiang Mai",
    "Phuket",
    "Pattaya"
  ],
  "Turkey": [
    "Istanbul",
    "Ankara",
    "Izmir",
    "Bursa"
  ],
  "United Arab Emirates": [
    "Dubai",
    "Abu Dhabi",
    "Sharjah",
    "Al Ain"
  ],
  "United Kingdom": [
    "London",
    "Birmingham",
    "Manchester",
    "Glasgow"
  ],
  "United States": [
    "New York",
    "Los Angeles",
    "Chicago",
    "Houston",
    "Phoenix"
  ],
  "Vietnam": [
    "Hanoi",
    "Ho Chi Minh City",
    "Da Nang",
    "Hai Phong"
  ],
  "Zimbabwe": [
    "Harare",
    "Bulawayo",
    "Mutare",
    "Gweru"
  ]
};

// ==============================
// Untuk Modal Create
// ==============================
window.initCountryCityDropdown = function () {
  const countrySelect = document.getElementById("countrySelect");
  const citySelect = document.getElementById("citySelect");
  if (!countrySelect || !citySelect) return;

  fillCountries(countrySelect);
  setupCountryChange(countrySelect, citySelect);
};

// ==============================
// Untuk Modal Edit
// ==============================
window.initEditCountryCityDropdown = function (selectedCountry, selectedCity) {
  const countrySelect = document.getElementById("editCountrySelect");
  const citySelect = document.getElementById("editCitySelect");
  if (!countrySelect || !citySelect) return;

  fillCountries(countrySelect);
  countrySelect.value = selectedCountry || "";

  setupCountryChange(countrySelect, citySelect, selectedCity);
};

// ==============================
// Fungsi: Isi dropdown negara
// ==============================
function fillCountries(selectElement) {
  selectElement.innerHTML = '<option selected hidden>Pilih Negara</option>';
  Object.keys(countriesCities).sort().forEach(country => {
    const option = document.createElement("option");
    option.value = country;
    option.textContent = country;
    selectElement.appendChild(option);
  });
}

// ==============================
// Fungsi: Saat negara berubah, isi kota
// ==============================
function setupCountryChange(countrySelect, citySelect, selectedCity = "") {
  const fillCities = () => {
    const selectedCountry = countrySelect.value;
    const cities = countriesCities[selectedCountry] || [];

    citySelect.innerHTML = '<option value="">Pilih Kota</option>';
    cities.sort().forEach(city => {
      const option = document.createElement("option");
      option.value = city;
      option.textContent = city;
      citySelect.appendChild(option);
    });

    if (selectedCity) citySelect.value = selectedCity;
  };

  countrySelect.addEventListener("change", fillCities);
  fillCities(); // jalankan sekali untuk inisialisasi awal
}
