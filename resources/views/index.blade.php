<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Luzi Health Centre | Home</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

  <style>
    /* Global Styles */
    body { font-family: 'Roboto', sans-serif; line-height: 1.6; color: #333; }
    a { text-decoration: none; }
    h1, h2, h3, h4, h5 { font-weight: 700; }

    /* Navbar */
    .navbar-brand span { font-weight: 700; font-size: 1.3rem; }
    .navbar-nav .nav-link { font-weight: 500; transition: 0.3s; }
    .navbar-nav .nav-link:hover { color: #ffb703 !important; }

    /* Hero Section */
    .hero { 
      background: linear-gradient(rgba(0, 119, 182,0.8), rgba(0, 180, 216,0.8)), url('assets/building.jfif') no-repeat center center/cover; 
      color: #fff; 
      padding: 120px 0; 
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    .hero h1 { font-size: 3rem; margin-bottom: 20px; }
    .hero p { font-size: 1.2rem; margin-bottom: 30px; }
    .btn-warning { background-color: #ffb703; border: none; font-weight: 500; }
    .btn-warning:hover { background-color: #faa307; }

    /* About Section */
    .about-img { border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.2); transition: transform 0.3s; }
    .about-img:hover { transform: scale(1.03); }
    .about-list li { margin-bottom: 10px; }

    /* Services Section */
    .card { border: none; border-radius: 15px; transition: transform 0.3s, box-shadow 0.3s; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 15px 25px rgba(0,0,0,0.2); }
    .card-title { color: #0077b6; font-weight: 600; }

    /* Video Section */
    .video-section { background-color: #f8f9fa; padding: 60px 0; }
    .video-section h2 { margin-bottom: 40px; }

    /* Footer */
    footer { background-color: #023e8a; color: #fff; padding: 40px 0; }
    footer a { color: #fff; transition: 0.3s; }
    footer a:hover { color: #ffb703; transform: scale(1.1); }

    /* Chat Widget */
    #aiChat { display: none; position: fixed; bottom: 90px; right: 20px; width: 320px; flex-direction: column; border-radius: 10px; box-shadow: 0 5px 25px rgba(0,0,0,0.3); background: #fff; overflow: hidden; z-index: 1000; }
    .ai-chat-header { background: #0077b6; color: #fff; padding: 12px; font-weight: 500; display: flex; justify-content: space-between; align-items: center; }
    .ai-chat-body { padding: 12px; height: 270px; overflow-y: auto; background: #f1f1f1; }
    .ai-chat-input { display: flex; }
    .ai-chat-input input { flex: 1; padding: 10px; border: none; border-top: 1px solid #ddd; border-radius: 0; }
    .ai-chat-input button { padding: 10px 15px; border: none; background: #0077b6; color: #fff; font-weight: 500; cursor: pointer; }
    .chat-btn { position: fixed; bottom: 20px; right: 20px; background: #0077b6; color: #fff; border: none; border-radius: 50%; width: 60px; height: 60px; font-size: 1.6rem; box-shadow: 0 5px 15px rgba(0,0,0,0.3); cursor: pointer; }

    .ai-msg { padding: 8px 12px; border-radius: 12px; margin-bottom: 10px; max-width: 80%; }
    .user-msg { background-color: #ffb703; color: #000; align-self: flex-end; }
    .bot-msg { background-color: #0077b6; color: #fff; align-self: flex-start; }

    /* Responsive */
    @media (max-width: 768px) {
      .hero h1 { font-size: 2.2rem; }
      .hero p { font-size: 1rem; }
      .card-body p { font-size: 0.95rem; }
      .hero { padding: 80px 0; }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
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
          <li class="nav-item"><a class="nav-link active" href="index">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="booking">Booking</a></li>
          <li class="nav-item"><a class="nav-link" href="contact">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="login">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero text-center">
    <div class="container">
      <h1>Welcome to Luzi Health Centre</h1>
      <p>Providing compassionate and professional healthcare services to our community.</p>
      <a href="booking.html" class="btn btn-warning btn-lg">Book an Appointment</a>
    </div>
  </section>

  <!-- About Section -->
  <section class="container my-5">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <h2>About Us</h2>
        <p>Luzi Health Centre offers a full range of medical and wellness services for individuals and families. Our team of doctors and nurses provide the highest quality care in a friendly environment.</p>
        <ul class="about-list">
          <li>24/7 Emergency Care</li>
          <li>Modern Laboratory and Pharmacy</li>
          <li>Professional Maternity Services</li>
        </ul>
      </div>
      <div class="col-md-6 text-center">
        <img src="assets/building.jfif" class="img-fluid about-img" alt="Health Centre Building">
      </div>
    </div>
  </section>

  <!-- Video Section -->
  <section class="video-section text-center">
    <div class="container">
      <h2>Watch Our Health Awareness Video</h2>
      <div class="ratio ratio-16x9 mx-auto" style="max-width: 800px;">
        <video controls poster="assets/photo.jfif" class="rounded">
          <source src="assets/Characteristics of an Effective Health Education Curriculum.publer.com.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="container my-5">
    <h2 class="text-center mb-4">Our Services</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <img src="assets/general consultation.jfif" class="card-img-top img-fluid p-3" alt="General Consultation">
          <div class="card-body">
            <h5 class="card-title">General Consultation</h5>
            <p class="card-text">Comprehensive health checkups and advice for all ages.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <img src="assets/maternity service.jfif" class="card-img-top img-fluid p-3" alt="Maternity Services">
          <div class="card-body">
            <h5 class="card-title">Maternity Services</h5>
            <p class="card-text">Safe and caring support for mothers and newborns.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <img src="assets/laboratory.jfif" class="card-img-top img-fluid p-3" alt="Laboratory">
          <div class="card-body">
            <h5 class="card-title">Laboratory</h5>
            <p class="card-text">Accurate diagnostic testing for effective treatment.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>


  <!-- Chat Widget
  <div id="aiChat" class="ai-chat d-flex flex-column">
    <div class="ai-chat-header"><span>Health Assistant 🤖</span><button id="closeChat">&times;</button></div>
    <div id="chatBody" class="ai-chat-body"></div>
    <div class="ai-chat-input">
      <input type="text" id="userMessage" placeholder="Ask your question...">
      <button id="sendMsg">Send</button>
    </div>
  </div>
  <button id="openChat" class="chat-btn">💬</button>

  <script>
    const openChatBtn = document.getElementById('openChat');
    const closeChatBtn = document.getElementById('closeChat');
    const aiChat = document.getElementById('aiChat');
    const chatBody = document.getElementById('chatBody');
    const sendBtn = document.getElementById('sendMsg');
    const userInput = document.getElementById('userMessage');

    openChatBtn.addEventListener('click', ()=>aiChat.style.display='flex');
    closeChatBtn.addEventListener('click', ()=>aiChat.style.display='none');
    sendBtn.addEventListener('click', sendMessage);
    userInput.addEventListener('keypress', function(e){ if(e.key==='Enter') sendMessage(); });

    function sendMessage(){
      const message = userInput.value.trim();
      if(!message) return;
      const userMsgDiv = document.createElement('div'); userMsgDiv.classList.add('ai-msg','user-msg'); userMsgDiv.textContent=message; chatBody.appendChild(userMsgDiv);
      userInput.value=''; chatBody.scrollTop=chatBody.scrollHeight;
      const botMsgDiv = document.createElement('div'); botMsgDiv.classList.add('ai-msg','bot-msg'); botMsgDiv.textContent="🤖 Please wait..."; chatBody.appendChild(botMsgDiv);
      chatBody.scrollTop=chatBody.scrollHeight;
      setTimeout(()=>{ botMsgDiv.textContent="Hello! I am Luzi Health Assistant. How can I help you today?"; },1000);
    }
  </script> -->

  <!-- Footer -->
  <footer class="text-center">
    <div class="container">
      <p>&copy; 2025 Luzi Health Centre | All Rights Reserved</p>
      <p>For more information, reach us via the links below:</p>
      <div class="social-icons mt-2">
        <a href="https://wa.me/256755522691" target="_blank" class="mx-2 fs-4">WhatsApp</a>
        <a href="https://facebook.com/" target="_blank" class="mx-2 fs-4">Facebook</a>
        <a href="https://instagram.com/" target="_blank" class="mx-2 fs-4">Instagram</a>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
