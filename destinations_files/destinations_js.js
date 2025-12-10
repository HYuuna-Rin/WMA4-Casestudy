document.addEventListener("DOMContentLoaded", function () {
  const categoryDivs = document.querySelectorAll("#contents > div");

  categoryDivs.forEach(categoryDiv => {
      const categoryId = categoryDiv.id;
      const floatingDiv = document.getElementById(`${categoryId}2`);
      
      if (floatingDiv) {
          const thirdParagraph = categoryDiv.querySelectorAll("p")[2];
          const secondParagraphInFloatingDiv = floatingDiv.querySelectorAll("p")[1];

          if (thirdParagraph && secondParagraphInFloatingDiv) {
              // Copy content from category 3rd paragraph to floating 2nd paragraph
              secondParagraphInFloatingDiv.innerHTML = thirdParagraph.innerHTML;
          }
      }
  });
});

//Function to retrieve query parameters from the URL
function getQueryParam(param) {
  const urlParams = new URLSearchParams(window.location.search);
  return urlParams.get(param);
}

// Get the 'region' parameter from the URL and preselect the combo box
document.addEventListener("DOMContentLoaded", function () {
  const region = getQueryParam('region');
  
  if (region) {
      const regionSelect = document.getElementById("regionSelect");
      regionSelect.value = region;

      const changeEvent = new Event("change");
      regionSelect.dispatchEvent(changeEvent);
  }
});

//UPDATING THE TITLE
document.getElementById("regionSelect").addEventListener("change", function() {
  updateTitleAndFilter();

  function updateTitleAndFilter() {
      const selectedRegion = document.getElementById("regionSelect").value;
      const title = document.getElementById("destinationsTitle");

      if (selectedRegion === "luzon") {
          title.innerHTML = '<div class="luzonTitle" id="luzonTitle">Destinations in Luzon</div>';
      } else if (selectedRegion === "visayas") {
          title.innerHTML = '<div class="visayasTitle" id="visayasTitle">Destinations in Visayas</div>';
      } else if (selectedRegion === "mindanao") {
          title.innerHTML = '<div class="mindanaoTitle" id="mindanaoTitle">Destinations in Mindanao</div>';
      }

      // Filter destinations based on region 
      filterDestinations(selectedRegion, getActiveCategories());
  }
});

// CATEGORY
const categoryButtons = document.querySelectorAll(".options button");
categoryButtons.forEach(button => {
  button.addEventListener("click", function() {
      toggleCategoryFilter(button);
  });
});

function getActiveCategories() {
  const activeCategories = [];
  categoryButtons.forEach(button => {
      if (button.classList.contains("active")) {
          activeCategories.push(button.id);
      }
  });
  return activeCategories;
}

// CATEGORY
function toggleCategoryFilter(button) {
  if (button.classList.contains("active")) {
      button.classList.remove("active");
  } else {
      // Remove the "active" class from all buttons
      categoryButtons.forEach(btn => btn.classList.remove("active"));
      // Add the "active" class to the clicked button
      button.classList.add("active");
  }
  const selectedRegion = document.getElementById("regionSelect").value;

  filterDestinations(selectedRegion, getActiveCategories());
}

function filterDestinations(region, categories) {
  const allDestinations = document.querySelectorAll(".contents div");
  allDestinations.forEach(dest => {
      const destRegion = dest.getAttribute("data-region");
      const destCategories = dest.getAttribute("data-category").split(" ");
      
      const regionMatch = destRegion === region || region === "";
      const categoryMatch = categories.some(category => destCategories.includes(category)) || categories.length === 0;

      if (regionMatch && categoryMatch) {
          dest.style.display = "block";
      } else {
          dest.style.display = "none";
      }
  });
}

// INITIAL FILTER
filterDestinations(document.getElementById("regionSelect").value, getActiveCategories());

// Show Floating Div
function showDiv(elementId) {
  document.getElementById('overlay').style.display = 'block';
  const floatEl = document.getElementById(elementId);
  floatEl.style.display = 'block';

  // Derive base destination id (without the trailing '2')
  const baseId = elementId.replace(/2$/, "");
  const cardEl = document.getElementById(baseId);
    try {
      // Use the 2nd <p> of the card (location line) as location text
      const locP = cardEl ? cardEl.querySelectorAll("p")[1] : null;
      let rawLocation = locP ? (locP.textContent || "").trim() : "";
      // Remove any leading non-word symbol (e.g., map-marker icon text bleed)
      rawLocation = rawLocation.replace(/^[^\p{L}\p{N}]+\s*/u, "").trim();

      if (rawLocation) {
      // Create or select a weather container at the top of the floating div
      let weatherBox = floatEl.querySelector(".weather-box");
      if (!weatherBox) {
        weatherBox = document.createElement("div");
        weatherBox.className = "weather-box";
        weatherBox.style.margin = "0.5rem 0 1rem";
        weatherBox.style.padding = "0.75rem";
        weatherBox.style.border = "1px solid #ddd";
        weatherBox.style.borderRadius = "8px";
        weatherBox.style.background = "#f9fafb";
        // Insert right after the title paragraph (first <p>) if present
        const firstP = floatEl.querySelector("p");
        if (firstP && firstP.nextSibling) {
          floatEl.insertBefore(weatherBox, firstP.nextSibling);
        } else {
          floatEl.prepend(weatherBox);
        }
      }

        weatherBox.innerHTML = "Loading current weather…";

        // Append country code if not present, include province for better geocoding
        let queryCity = rawLocation;
        if (!/\bPH\b/i.test(queryCity)) {
          queryCity = `${queryCity}, PH`;
        }

        fetch(`weather.php?city=${encodeURIComponent(queryCity)}`)
        .then(r => r.text())
        .then(html => { weatherBox.innerHTML = html; })
        .catch(() => { weatherBox.innerHTML = "Unable to load weather right now."; });
    }
  } catch (e) {
    // Fail quietly
  }
}

// Close Floating Div
function closeDiv(elementId) {
  document.getElementById(elementId).style.display = 'none';
  document.getElementById('overlay').style.display = 'none';
}

// BUTTON CLICKED INDICATION
function toggleColor(elementId) {
  const categoryButtons = document.querySelectorAll(".options button");

  const button = document.getElementById(elementId);

  if (button.classList.contains("clicked")) {
      button.classList.remove("clicked");
  } else {
      categoryButtons.forEach(btn => btn.classList.remove("clicked"));
      button.classList.add("clicked");
  }
}