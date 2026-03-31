<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400;500&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>
<body>


<aside class="sidebar">
  <div class="logo">
    <h1>Admin Panel<span>.</span></h1>

  </div>
 <nav class="nav">
  <div class="nav-label">Menu</div>

  <a class="nav-item" href="{{route('dash')}}" >
    <span class="nav-icon"></span> Place
  </a>
 
  <a class="nav-item" href="{{route('user')}}" >
    <span class="nav-icon"></span> Home 
  </a>
    <a class="nav-item" href="{{route('recommend')}}" >
    <span class="nav-icon"></span> Recommendation
  </a>
</nav>
 
</aside>

<!-- Main -->
<main class="main">
 
  @yield('content')
 

</main>



<!-- Toast -->
<div class="toast-container" id="toasts"></div>

</body>
</html>
