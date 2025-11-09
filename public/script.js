// Booking and Contact Form Logic
document.addEventListener("DOMContentLoaded", () => {
  const bookingForm = document.getElementById("bookingForm");
  const contactForm = document.getElementById("contactForm");

  if (bookingForm) {
    bookingForm.addEventListener("submit", (e) => {
      e.preventDefault();
      document.getElementById("message").innerText = "✅ Booking submitted successfully!";
      bookingForm.reset();
    });
  }

  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();
      document.getElementById("contactMsg").innerText = "✅ Message sent successfully!";
      contactForm.reset();
    });
  }
});
