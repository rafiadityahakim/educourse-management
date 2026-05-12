<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EduCourse Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    function toggleDarkMode(){
      document.body.classList.toggle('bg-dark');
      document.body.classList.toggle('text-white');
    }
  </script>
</head>
<body>
  @include('partials.navbar')
  <div class="container mt-4">@yield('content')</div>
  @include('partials.footer')
  <button onclick="toggleDarkMode()" class="btn btn-secondary mt-3">Toggle Dark Mode</button>
</body>
</html>
