// Alert system for form submissions
document.addEventListener('DOMContentLoaded', () => {
  const success = new URLSearchParams(window.location.search).get('success');
  const error = new URLSearchParams(window.location.search).get('error');

  if (success) {
    alert(`✅ ${decodeURIComponent(success)}`);
  } else if (error) {
    alert(`❌ ${decodeURIComponent(error)}`);
  }
});

// Validate booking form before submit
const bookingForm = document.querySelector("#bookingForm");
if (bookingForm) {
  bookingForm.addEventListener("submit", function (e) {
    const date = document.querySelector("#appointment_date").value;
    const time = document.querySelector("#appointment_time").value;
    if (!date || !time) {
      e.preventDefault();
      alert("Please select both date and time for the appointment.");
    }
  });
}

// Confirm cancelation
const cancelButtons = document.querySelectorAll(".cancel-btn");
cancelButtons.forEach(btn => {
  btn.addEventListener("click", (e) => {
    if (!confirm("Are you sure you want to cancel this appointment?")) {
      e.preventDefault();
    }
  });
});
