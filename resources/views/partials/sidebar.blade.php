<div class="sidebar glass-sidebar">
  <div class="sidebar-wrapper">
    <div class="logo">
      <a href="#" class="logo-text">AI IMAGE UPSCALER</a>
    </div>

    <ul class="nav">
      <li class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <a href="{{ url('/dashboard') }}">
          <i class="fa fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
      <li>
        <a href="#">
          <i class="fa fa-image"></i>
          <p>My Images</p>
        </a>
      </li>
      <li>
        <a href="#">
          <i class="fa fa-cog"></i>
          <p>Settings</p>
        </a>
      </li>
      <li>
        <a href="{{ route('logout') }}">
          <i class="fa fa-sign-out"></i>
          <p>Logout</p>
        </a>
      </li>
    </ul>
  </div>
</div>

<style>
/* 🌫️ Glass Sidebar Style */
.glass-sidebar {
  position: fixed;
  top: 0;
  left: 0;
  height: 100vh;
  width: 240px;
  background: rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-right: 1px solid rgba(255, 255, 255, 0.15);
  box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
  color: #fff;
  transition: all 0.3s ease;
  z-index: 10;
}

.glass-sidebar:hover {
  background: rgba(255, 255, 255, 0.12);
}

/* Logo */
.logo {
  padding: 30px 20px 15px;
  text-align: center;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

.logo-text {
  color: #fff;
  font-weight: 700;
  font-size: 16px;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  text-decoration: none;
}

/* Navigation */
.nav {
  list-style: none;
  padding: 0;
  margin: 30px 0 0 0;
}

.nav li {
  margin: 10px 0;
}

.nav li a {
  display: flex;
  align-items: center;
  gap: 14px;
  color: rgba(255,255,255,0.8);
  text-decoration: none;
  padding: 12px 24px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 500;
  transition: all 0.2s ease;
}

.nav li a i {
  font-size: 16px;
}

.nav li a:hover {
  background: rgba(255, 255, 255, 0.15);
  color: #00b4ff;
  transform: translateX(4px);
}

/* Active Link */
.nav li.active a {
  background: rgba(255, 255, 255, 0.25);
  color: #00b4ff;
  font-weight: 600;
  box-shadow: inset 0 0 6px rgba(255,255,255,0.3);
}

/* Responsive */
@media (max-width: 992px) {
  .glass-sidebar {
    width: 200px;
  }
  .nav li a {
    font-size: 14px;
    padding: 10px 18px;
  }
}
</style>
