<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
      <!-- Logo Header -->
      <div class="logo-header" data-background-color="dark">
        <a href="" class="logo">
          <img
              src="{{ asset('assets/img/whitepng.png')}}"
              alt="navbar brand"
              class="navbar-brand navbar-brand-logo"
          />
        </a>
        <div class="nav-toggle">
          <button class="btn btn-toggle toggle-sidebar">
            <i class="gg-menu-right"></i>
          </button>
          <button class="btn btn-toggle sidenav-toggler">
            <i class="gg-menu-left"></i>
          </button>
        </div>
        <button class="topbar-toggler more">
          <i class="gg-more-vertical-alt"></i>
        </button>
      </div>
      <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
      <div class="sidebar-content">
        <ul class="nav nav-secondary">
          <li class="nav-item active">
            <a
              href="{{route('dashboard')}}"
              class="collapsed"
              aria-expanded="false"
            >
              <i class="fas fa-home"></i>
              <p>Dashboard</p>
            </a>

          </li>
          <li class="nav-section">
            <span class="sidebar-mini-icon">
              <i class="fa fa-ellipsis-h"></i>
            </span>
            <h4 class="text-section">BOOKINGS AND REPORTS</h4>
          </li>

        <li class="nav-item">
            <a data-bs-toggle="collapse" href="#tables2">
              <i class="fas fa-layer-group"></i>
              <p>Bookings</p>
              <span class="caret"></span>
            </a>
            <div class="collapse" id="tables2">
              <ul class="nav nav-collapse">
                <li>
                  <a href="{{route('allbooking')}}">
                    <span class="sub-item">All Bookings</span>
                  </a>
                </li>
                 <li>
                <a href="{{route('datefilterbooking')}}">
                  <span class="sub-item">Date Filter</span>
                </a>
                <li>
                  <a href="{{route('todayregisteredbooking')}}">
                    <span class="sub-item">Today's Bookings</span>
                  </a>
                </li>               
              </ul>
            </div>
          </li>     
        
          
          <li class="nav-item">
            <a data-bs-toggle="collapse" href="#tables">
              <i class="fas fa-clipboard-list"></i>
              <p>Reports</p>
              <span class="caret"></span>
            </a>
            <div class="collapse" id="tables">
              <ul class="nav nav-collapse">
                <li>
                  <a href="{{route('currentmonthreport')}}">
                    <span class="sub-item">Current Month Bookings</span>
                  </a>
                </li>
                <li>
                  <a href="{{route('todayrevenuereport')}}">
                    <span class="sub-item">Today's Revenue </span>
                  </a>
                </li>
                <li>
                  <a href="{{route('monthtodaterevenuereport')}}">
                    <span class="sub-item">Month to Date Revenue </span>
                  </a>
                </li>
                  <li>
                  <a href="{{route('yearrevenuereport')}}">
                    <span class="sub-item">Annual Revenue </span>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a data-bs-toggle="collapse" href="#tables4">
              <i class="fas fa-layer-group"></i>
              <p>Rates</p>
              <span class="caret"></span>
            </a>
            <div class="collapse" id="tables4">
              <ul class="nav nav-collapse">
                <li>
                  <a href="{{route('rate')}}">
                    <span class="sub-item">One way</span>
                  </a>
                </li>
                 <li>
                <a href="{{route('roundrate')}}">
                  <span class="sub-item">Round trip</span>
                </a>
                     </li>
                <li>
                <a href="{{route('tour')}}">
                  <span class="sub-item">Tour</span>
                </a>
                     </li>

              </ul>
            </div>
          </li>  
          

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">SETTINGS</h4>
              </li>

               <li class="nav-item">
                <a href="{{route('alluserlist')}}">
                  <i class="fas fa-user"></i>
                  <p>Users</p>

                </a>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#tables1">
                  <i class="fas fa-table"></i>
                  <p>Setting</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="tables1">
                  <ul class="nav nav-collapse">
                    <li>
                       <a href="{{route('csetting')}}">
                        <span class="sub-item">Company</span>
                      </a>
                    </li>                    
                  </ul>
                </div>
              </li>
        </ul>
      </div>
    </div>
  </div>
