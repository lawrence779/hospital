<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | Luzi Health Centre</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966484.png" alt="Logo" width="45" class="me-2">
        <span>Luzi Health Centre</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="booking">Booking</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact">Contact</a></li>
           <li class="nav-item"><a class="nav-link active" href="login">login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Form -->
  <section class="container my-5">
    <h1 class="text-center mb-4">Contact Us</h1>
    <form id="contactForm" class="mx-auto" style="max-width:600px;" action="{{route('store')}}"method="post">
      @csrf
      <div class="mb-3">
        <input type="text" class="form-control" id="contactName" placeholder="Enter your name" required name="name">
      </div>
      <div class="mb-3">
        <input type="email" class="form-control" id="contactEmail" placeholder="Enter your email" required name="email">
      </div>
      <div class="mb-3">
        <textarea class="form-control" id="contactMessage" rows="5" placeholder="Write your message" required name="message"></textarea>
      </div>
      <button type="submit" class="btn btn-primary w-100">Send Message</button>
      <p id="contactMsg" class="mt-3 text-success"></p>
    </form>
  </section>

  <footer class="bg-primary text-white text-center py-3">
    &copy; 2025 Luzi Health Centre | All Rights Reserved
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- <script src="script.js"></script> -->
</body>
</html>
