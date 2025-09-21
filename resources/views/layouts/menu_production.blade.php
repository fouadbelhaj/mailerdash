@if(Request::is('e-campaign-test*') || Request::is('emailCampaigns*'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-paper-plane" style="color:#717985;"></i>
        <span>Campaigns</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        <li class="{{ Request::is('emailCampaigns*') ? 'active' : '' }}">
            <a href="{!! route('emailCampaigns.create') !!}"><i class="fa fa-plus-circle"></i><span>Create New</span></a>
        </li>
        
        <li class="{{ Request::is('emailCampaigns*') ? 'active' : '' }}">
            <a href="{!! route('emailCampaigns.index') !!}"><i class="fa fa-plus-circle"></i><span>Email Campaigns</span></a>
        </li>
        
    </ul>
</li>

@if(Request::is('categories*') || Request::is('allowed-email-lists'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-book" style="color:#2E97C5;"></i>
        <span>Subscribers</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        <li class="{{ Request::is('allowed-email-lists') ? 'active' : '' }}">
            <a href="{!! url('/allowed-email-lists') !!}"><i class="fa fa-plus-circle"></i><span>Email Lists</span></a>
        </li>
        
        
    </ul>
</li>

@if(Request::is('power-mta-manager*') ||
Request::is('power-mta-queues*') ||
Request::is('allowed-delivery-servers-interfaces'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-server" style="color:#EA7317;"></i>
        <span>Deliverability</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        <li class="{{ Request::is('allowed-delivery-servers-interfaces') ? 'active' : '' }}">
            <a href="{!! url('/allowed-delivery-servers-interfaces') !!}"><i class="fa fa-plus-circle"></i><span>Delivery Servers Interfaces</span></a>
        </li>
        
        <li class="{{ Request::is('power-mta-manager*') ? 'active' : '' }}">
            <a href="{!! url('/power-mta-manager') !!}"><i class="fa fa-plus-circle"></i><span>PowerMTA Manager</span></a>
        </li>

        <li class="{{ Request::is('power-mta-queues*') ? 'active' : '' }}">
            <a href="{!! url('/power-mta-queues') !!}"><i class="fa fa-plus-circle"></i><span>PowerMTA Queues</span></a>
        </li>
        
    </ul>
</li>

@if(Auth::user()->isOfferManager())
    @if(Request::is('sponsors*') ||
    Request::is('offers*') || 
    Request::is('suppressionProcesses*') ||
    Request::is('sponsor-auto-login') ||
    Request::is('suppressionListDownloadCenters*'))
    <li class="treeview active menu-open" style="height: auto;">
    @else
    <li class="treeview" style="height: auto;">
    @endif
        <a href="#">
            <i class="fa fa-share-alt" style="color:#618C47;"></i>
            <span>Networks & Offers</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li class="{{ Request::is('sponsors*') ? 'active' : '' }}">
                <a href="{!! route('sponsors.index') !!}"><i class="fa fa-plus-circle"></i><span>Sponsors</span></a>
            </li>
            
            <li class="{{ Request::is('offers*') ? 'active' : '' }}">
                <a href="{!! route('offers.index') !!}"><i class="fa fa-plus-circle"></i><span>Offers</span></a>
            </li>
            
            <li class="{{ Request::is('suppressionProcesses*') ? 'active' : '' }}">
                <a href="{!! route('suppressionProcesses.index') !!}"><i class="fa fa-plus-circle"></i><span>Suppression (A)</span></a>
            </li>
            <li class="{{ Request::is('suppressionListDownloadCenters*') ? 'active' : '' }}">
                <a href="{{ route('suppressionListDownloadCenters.index') }}"><i class="fa fa-plus-circle"></i><span>Suppression (B)</span></a>
            </li>
            
        </ul>
    </li>
@else
    @if(Request::is('sponsor-auto-login') || Request::is('allowed-offers'))
    <li class="treeview active menu-open" style="height: auto;">
    @else
    <li class="treeview" style="height: auto;">
    @endif
        <a href="#">
            <i class="fa fa-share-alt" style="color:#618C47;"></i>
            <span>Networks & Offers</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
    
            <li class="{{ Request::is('allowed-offers') ? 'active' : '' }}">
                <a href="{!! url('/allowed-offers') !!}"><i class="fa fa-plus-circle"></i><span>Offers</span></a>
            </li>
            
            <li class="{{ Request::is('sponsor-auto-login') ? 'active' : '' }}">
                <a href="{!! route('sponsor.auto.login') !!}"><i class="fa fa-plus-circle"></i><span>Auto Login</span></a>
            </li>
    
        </ul>
    </li>
@endif

@if(Request::is('upload-creative-images*'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-camera-retro" style="color:#BC4749;"></i>
        <span>Media</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        <li class="{{ Request::is('upload-creative-images*') ? 'active' : '' }}">
            <a href="{!! route('upload.creative.images.form') !!}"><i class="fa fa-plus-circle"></i><span>Creative images</span></a>
        </li>
        
        @if (Auth()->user()->isOfferManager())
            <li class="{{ Request::is('files-manager*') ? 'active' : '' }}">
                <a href="{!! url('/files-manager') !!}"><i class="fa fa-plus-circle"></i><span>Files manager</span></a>
            </li>
        @endif

    </ul>
</li>


@if(Request::is('tools*') || 
Request::is('notes*') ||
Request::is('bitly-api'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-cubes" style="color:#2E97C5;"></i>
        <span>Tools</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        <li class="{{ Request::is('notes*') ? 'active' : '' }}">
            <a href="{{ route('notes.index') }}"><i class="fa fa-plus-circle"></i><span>Notes</span></a>
        </li>
        
        <li class="{{ Request::is('tools/editor') ? 'active' : '' }}">
            <a href="{!! url('/tools/editor') !!}"><i class="fa fa-plus-circle"></i><span>Editor</span></a>
        </li>
        
        <li class="{{ Request::is('bitly-api') ? 'active' : '' }}">
            <a href="{!! url('/bitly-api') !!}"><i class="fa fa-plus-circle"></i><span>Bitly API</span></a>
        </li>
        
        <li class="{{ Request::is('tools/black-list-checker') ? 'active' : '' }}">
            <a href="{!! url('/tools/black-list-checker') !!}"><i class="fa fa-plus-circle"></i><span>IP/Dom Blacklist</span></a>
        </li>
        
        <li class="{{ Request::is('tools/networking') ? 'active' : '' }}">
            <a href="{!! url('/tools/networking') !!}"><i class="fa fa-plus-circle"></i><span>Networking/DNS</span></a>
        </li>
        
        <li class="{{ Request::is('tools/web-scraping') ? 'active' : '' }}">
            <a href="{!! url('/tools/web-scraping') !!}"><i class="fa fa-plus-circle"></i><span>Scraping Keywords</span></a>
        </li>
        
        <li class="{{ Request::is('tools/external-resources') ? 'active' : '' }}">
            <a href="{!! url('/tools/external-resources') !!}"><i class="fa fa-plus-circle"></i><span>External Resources</span></a>
        </li>
        
    </ul>
</li>

@if (Auth::user()->isOfferManager())
    @if(Request::is('user-resources*') || Request::is('security*'))
        <li class="treeview active menu-open" style="height: auto;">
    @else
        <li class="treeview" style="height: auto;">
    @endif
        <a href="#">
            <i class="fa fa-shield" style="color:#EF7F56;"></i>
            <span>Security & Production</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            
            <li class="{{ Request::is('user-resources*') ? 'active' : '' }}">
                <a href="{!! route('user.resources') !!}"><i class="fa fa-plus-circle"></i><span> Users Resources</span></a>
            </li>
        </ul>
    </li>
@endif

