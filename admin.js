document.getElementById('addAdminForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const donorId = document.getElementById('donorId').value.trim();

  const messageBox = document.getElementById('messageBox');

  if (donorId === "") {
    messageBox.textContent = "❌ Please enter a valid Donor ID.";
    messageBox.style.color = "red";
    return;
  }

  // Simulated success message (replace with backend logic later)
  messageBox.textContent = `✅ Donor ID ${donorId} has been added as an admin.`;
  messageBox.style.color = "green";
  document.getElementById('donorId').value = "";
});