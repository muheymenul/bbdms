// Sample data: replace with AJAX/fetch call to your backend later
const bloodData = {
  "A+": 12,
  "A-": 5,
  "B+": 8,
  "B-": 3,
  "AB+": 4,
  "AB-": 1,
  "O+": 15,
  "O-": 7
};

// Reference to the grid container
const grid = document.getElementById('blood-grid');

// Dynamically create a card for each blood group
function renderBloodAvailability(data) {
  grid.innerHTML = '';  // Clear any existing cards

  Object.entries(data).forEach(([group, units]) => {
    const card = document.createElement('div');
    card.className = 'card';

    card.innerHTML = `
      <div class="group">${group}</div>
      <div class="units">${units} U</div>
    `;

    grid.appendChild(card);
  });
}

// Initial render
renderBloodAvailability(bloodData);

// For future admin updates, you might expose a function like:
// function updateAvailability(group, newUnits) { ... }