

 <aside class="main-sidebar sidebar-dark-primary elevation-2" style="background-color:#1C2833;">
  
  <!-----title------>
  <a href="{{ route('home') }}" class="brand-link">
   <center>
    <span class="brand-text font-weight-white">Blog Site</span>
   </center>
  </a>
 
  <div class="sidebar">



   <!-- Sidebar Menu -->
  <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">   
      
      <!----- Category ------>
      <li class="nav-item {{ request()->routeIs('category.*') ? 'menu-open' : '' }}">
        <a href="#" class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}">
          <i class="nav-icon fas fa-th"></i>
          <p>
            Manage Category
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>

        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="{{ route('category.add') }}" 
              class="nav-link {{ request()->routeIs('category.add') ? 'active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>Add Category</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('category.view') }}" 
              class="nav-link {{ request()->routeIs('category.view') ? 'active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>View Category</p>
            </a>
          </li>
        </ul>
      </li>


      <!------ Blog / Post -------->
      <li class="nav-item {{ request()->routeIs('blog.*') ? 'menu-open' : '' }}">
        <a href="#" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">
          <i class="nav-icon fas fa-th"></i>
          <p>
            Manage Post
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>

        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="{{ route('blog.add') }}" 
              class="nav-link {{ request()->routeIs('blog.add') ? 'active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>Add Post</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('blog.view') }}" 
              class="nav-link {{ request()->routeIs('blog.view') ? 'active' : '' }}">
              <i class="far fa-circle nav-icon"></i>
              <p>View Post</p>
            </a>
          </li>
        </ul>
      </li>

    </ul>
  </nav>

     
  </div> 
 </aside>