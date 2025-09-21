<aside class="main-sidebar" id="sidebar-wrapper">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

        <!-- Sidebar user panel (optional) -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="/img/user.png" class="img-circle"
                     alt="User Image"/>
            </div>
            <div class="pull-left info">
                @if (Auth::guest())
                <p>InfyOm</p>
                @else
                    <p>{{ ucwords(Auth::user()->name) }}</p>
                @endif
                <!-- Status -->
                @if (Auth::user()->isAdmin())
                    <a href="#"><i class="fa fa-circle text-success"></i> Administration</a>
                @elseif (Auth::user()->isOfferManager())
                    <a href="#"><i class="fa fa-circle text-primary"></i> Offer Manager</a>
                @else
                    <a href="#"><i class="fa fa-circle text-warning"></i> Production</a>
                @endif

            </div>
        </div>

        <!-- search form (Optional) -->
        <form action="" method="get" class="sidebar-form">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Search..." id="search_bar" readonly/>
                <span class="input-group-btn">
                  <button type='submit' id='search-btn' class="btn btn-flat"><i class="fa fa-fw fa-eraser"></i>
                  </button>
                </span>
            </div>
        </form>
        <!-- Sidebar Menu -->
        
        

        <ul class="sidebar-menu" data-widget="tree">
            @if(Auth::user()->isAdmin())
                @include('layouts.menu')
            @else
                @include('layouts.menu_production')
            @endif
        </ul>
        <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
</aside>
