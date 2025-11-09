<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Luzi Health Centre</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
    }

    .sidebar {
      width: 240px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: #007b5e;
      color: white;
      padding-top: 30px;
    }

    .sidebar h2 {
      text-align: center;
      font-weight: bold;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
      text-decoration: none;
      font-size: 16px;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background: #00563f;
      text-decoration: none;
    }

    .main-content {
      margin-left: 240px;
      padding: 20px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: white;
      padding: 15px 25px;
      border-radius: 10px;
      box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
    }

    .logout-btn {
      background: #dc3545;
      border: none;
      color: white;
      padding: 8px 18px;
      border-radius: 8px;
      cursor: pointer;
    }

    .logout-btn:hover {
      background: #b52a37;
    }

    .add-btn {
      background: #007bff;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
    }

    .add-btn:hover {
      background: #0056b3;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
    }

    .modal-header {
      background: #007b5e;
      color: white;
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Luzi Health</h2>
    <a href="#"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="#"><i class="fas fa-users me-2"></i> Patients</a>
    <a href="#"><i class="fas fa-calendar-check me-2"></i> Bookings</a>
    <a href="#"><i class="fas fa-chart-line me-2"></i> Reports</a>
    <a href="#"><i class="fas fa-cogs me-2"></i> Settings</a>
     <a href="#"><i class="fas fa-cogs me-2"></i>login</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="topbar">
      <h4>Welcome, Admin</h4>
      <button class="logout-btn" onclick="logout()">Logout</button>
    </div>

    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Patients List</h5>
        <button class="add-btn" data-bs-toggle="modal" data-bs-target="#addPatientModal">
          <i class="fas fa-user-plus me-2"></i>Add Patient
        </button>
      </div>

      <div class="card p-4">
        <table class="table table-hover">
          <thead class="table-success">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Age</th>
              <th>Condition</th>
              <th>Date Registered</th>
            </tr>
          </thead>
          <tbody id="patientTable">
            <tr>
              <td>1</td>
              <td>John Doe</td>
              <td>34</td>
              <td>Fever</td>
              <td>2025-11-08</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Patient Modal -->
  <div class="modal fade" id="addPatientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add New Patient</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="patientForm">
            <div class="mb-3">
              <label for="pName" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="pName" required>
            </div>
            <div class="mb-3">
              <label for="pAge" class="form-label">Age</label>
              <input type="number" class="form-control" id="pAge" required>
            </div>
            <div class="mb-3">
              <label for="pCondition" class="form-label">Condition</label>
              <input type="text" class="form-control" id="pCondition" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Save Patient</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Check if logged in
    const isLoggedIn = localStorage.getItem('isAdminLoggedIn');
    if (!isLoggedIn) {
      alert('Please login first!');
      window.location.href = 'admin-login.html';
    }

    function logout() {
      localStorage.removeItem('isAdminLoggedIn');
      alert('Logged out successfully!');
      window.location.href = 'admin-login.html';
    }

    // Add new patient to table
    const form = document.getElementById('patientForm');
    const table = document.getElementById('patientTable');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const name = document.getElementById('pName').value;
      const age = document.getElementById('pAge').value;
      const condition = document.getElementById('pCondition').value;
      const date = new Date().toISOString().split('T')[0];

      const newRow = document.createElement('tr');
      newRow.innerHTML = `
        <td>${table.rows.length + 1}</td>
        <td>${name}</td>
        <td>${age}</td>
        <td>${condition}</td>
        <td>${date}</td>
      `;
      table.appendChild(newRow);

      form.reset();
      const modal = bootstrap.Modal.getInstance(document.getElementById('addPatientModal'));
      modal.hide();

      alert('Patient added successfully!');
    });
     // Redirect to login page if not logged in
  if (localStorage.getItem('isAdminLoggedIn') !== 'true') {
    window.location.href = 'login.html';
  }

  // Logout function
  function logout() {
    localStorage.removeItem('isAdminLoggedIn');
    alert('You have been logged out.');
    window.location.href = 'login.html';
  }
  </script>

</body>
</html>
