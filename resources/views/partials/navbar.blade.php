<style>
/* Glass navbar */
.navbar {
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Blur background behind the navbar */
    -webkit-backdrop-filter: blur(10px); /* Safari support */
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); /* Optional subtle shadow */
    border-bottom: 1px solid rgba(255, 255, 255, 0.3); /* Optional subtle border */
}
.navbar .nav-link {
    color: #fff; /* Text color for contrast */
}
.navbar .nav-link:hover {
    color: #ddd;
}
.navbar .navbar-brand {
    color: #fff;
    font-weight: bold;
}
.footer {
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Blur background behind the navbar */
    -webkit-backdrop-filter: blur(10px); /* Safari support */
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); /* Optional subtle shadow */
    border-bottom: 1px solid rgba(255, 255, 255, 0.3); /* Optional subtle border */
}
.glass-card {
    background: rgba(255, 255, 255, 0.5); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Blur background behind the navbar */
    -webkit-backdrop-filter: blur(10px); /* Safari support */
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); /* Optional subtle shadow */
    border-bottom: 1px solid rgba(255, 255, 255, 0.3); /* Optional subtle border */
}
</style>

<nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <div class="navbar-wrapper">
      <a class="navbar-brand" style="color:black" href="#">@yield('title','Dashboard')</a>
    </div>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="#"><i class="fa fa-bell"></i></a>
        </li>
        <li class="nav-item">
          <a class="nav-link"style="color:black" href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Log out
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
