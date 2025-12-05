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
  document.getElementById(elementId).style.display = 'block';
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