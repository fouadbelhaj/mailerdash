<!-- Running campaigns -->
<li class="dropdown tasks-menu">
    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true" title="All your running campaigns">
      <i class="fa fa-fw fa-send-o"></i>
      <span class="label label-info">{{
          Auth::user()
              ->emailCampaigns()
              ->where('status', \App\Models\EmailCampaign::RUNNING_FLAG)
              ->whereRaw('DATE(created_at) = CURDATE()')
              ->count()
        }}</span>
    </a>
    <ul class="dropdown-menu">
      <li class="header">Running email campaigns</li>
      <li>
        <!-- inner menu: contains the actual data -->
        <ul class="menu">
            
            @foreach(Auth::user()
              ->emailCampaigns()
              ->where('status', \App\Models\EmailCampaign::RUNNING_FLAG)
              ->whereRaw('DATE(created_at) = CURDATE()')
              ->get() as $ecamp)
            <li><!-- Task item -->
              <a href="#">
                <h3>
                  {{ $ecamp->name }}
                  <small class="pull-right">{{ $ecamp->progress }}%</small>
                </h3>
                <div class="progress xs">
                  <div class="progress-bar progress-bar-aqua" style="width: {{ $ecamp->progress }}%" 
                    role="progressbar" aria-valuenow="{{ $ecamp->progress }}" aria-valuemin="0" aria-valuemax="100">
                    <span class="sr-only">{{ $ecamp->progress }}% Complete</span>
                  </div>
                </div>
              </a>
            </li>
            <!-- end task item -->
            @endforeach
        </ul>
      </li>
      <li class="footer">
        <a href="/emailCampaigns">View all email campaigns</a>
      </li>
    </ul>
</li>