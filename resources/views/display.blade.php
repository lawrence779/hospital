<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages | Luzi Health Centre</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f7fa;
      font-family: 'Poppins', sans-serif;
    }

    .table-container {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    table {
      border-collapse: collapse;
      width: 100%;
    }

    thead {
      background-color: #007bff;
      color: white;
    }

    tbody tr:hover {
      background-color: #f1f1f1;
    }

    footer {
      background-color: #007bff;
      color: white;
      padding: 15px;
      text-align: center;
      margin-top: 50px;
    }
  </style>
</head>
<body>


  <section class="container my-5">
    <div class="table-container">
      <h2 class="text-center mb-4">Contact Messages</h2>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <table class="table table-bordered text-center align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
          </tr>
        </thead>
        <tbody>
          @foreach($healthy as $healthy)
            <tr>
              <td>{{ $healthy->id }}</td>
              <td>{{ $healthy->name }}</td>
              <td>{{ $healthy->email }}</td>
              <td>{{ $healthy->message }}</td>
            </tr>
          
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <footer>
    &copy; 2025 Luzi Health Centre | All Rights Reserved
  </footer>

</body>
</html>
