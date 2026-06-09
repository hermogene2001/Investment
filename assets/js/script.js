// Simulate fetching user data from the database
$(document).ready(function () {
    // Example user data (replace with actual DB fetch)
    const userData = {
      name: "John Doe",
      email: "john.doe@example.com",
      balance: 15000,
    };
  
    // Populate user details
    $("#username").text(userData.name);
    $("#user-email").text(userData.email);
    $("#user-balance").text(userData.balance.toLocaleString());
  });
  
  // Start Investing Button Action
  function startInvesting() {
    alert("Redirecting to investment options...");
    // Redirect to investment page or show a modal
  }