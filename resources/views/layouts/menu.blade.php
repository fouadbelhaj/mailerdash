@if(Request::is('emailCampaigns*'))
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
        
        <li class="{{ Request::is('emailCampaigns/create') ? 'active' : '' }}">
            <a href="{!! route('emailCampaigns.create') !!}"><i class="fa fa-plus-circle"></i><span>Create New</span></a>
        </li>
        
        <li class="{{ Request::is('emailCampaigns*') ? 'active' : '' }}">
            <a href="{!! route('emailCampaigns.index') !!}"><i class="fa fa-plus-circle"></i><span>Email Campaigns</span></a>
        </li>
        
    </ul>
</li>

@if(Request::is('categories*') || 
Request::is('emailLists*') || 
Request::is('emailListSubscribers*') || 
Request::is('email-list-subscribers-bulk-download') ||
Request::is('tags*') ||
Request::is('subscribers-manager*') ||
Request::is('geos*') ||
Request::is('engagements*') ||
Request::is('verticals*') ||
Request::is('email-list-upload-center') ||
Request::is('subscribers-black-list*'))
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
        
        @if (auth()->user()->isAdmin())
            
            <li class="{{ Request::is('categories*') ? 'active' : '' }}">
                <a href="{!! route('categories.index') !!}"><i class="fa fa-plus-circle"></i><span>Categories (ESP's)</span></a>
            </li>
            
            <li class="{{ Request::is('geos*') ? 'active' : '' }}">
                <a href="{{ route('geos.index') }}"><i class="fa fa-plus-circle"></i><span>Geos</span></a>
            </li>
            
            <li class="{{ Request::is('engagements*') ? 'active' : '' }}">
                <a href="{{ route('engagements.index') }}"><i class="fa fa-plus-circle"></i><span>Engagements</span></a>
            </li>
            
            <li class="{{ Request::is('verticals*') ? 'active' : '' }}">
                <a href="{{ route('verticals.index') }}"><i class="fa fa-plus-circle"></i><span>Verticals</span></a>
            </li>
            
            <li class="{{ Request::is('emailLists*') ? 'active' : '' }}">
                <a href="{!! route('emailLists.index') !!}"><i class="fa fa-plus-circle"></i><span>Email Lists</span></a>
            </li>
            
            <li class="{{ Request::is('email-list-upload-center') ? 'active' : '' }}">
                <a href="{!! route('emailListSubscribers.upload.form') !!}"><i class="fa fa-plus-circle"></i><span>Upload Center</span></a>
            </li>
            
            <li class="{{ Request::is('email-list-subscribers-bulk-download') ? 'active' : '' }}">
                <a href="{!! route('email_list_subscribers_bulk_download_form') !!}"><i class="fa fa-plus-circle"></i><span>Download Center</span></a>
            </li>
            
            <li class="{{ Request::is('tags*') ? 'active' : '' }}">
                <a href="{!! route('tags.index') !!}"><i class="fa fa-plus-circle"></i><span>Tags</span></a>
            </li>
    
            <li class="{{ Request::is('subscribers-black-list*') ? 'active' : '' }}">
                <a href="{!! url('/subscribers-black-list') !!}"><i class="fa fa-plus-circle"></i><span>Find Emails (Black-List)</span></a>
            </li>
            
            <li class="{{ Request::is('subscribers-manager*') ? 'active' : '' }}">
                <a href="{!! route('subscribers.manager.index') !!}"><i class="fa fa-plus-circle"></i><span>Subscribers Manager</span></a>
            </li>
        @endif
        
    </ul>
</li>

@if(Request::is('providers*') || 
Request::is('domains*') || 
Request::is('deliveryServers*') || 
Request::is('deliveryServerInterfaces*') ||
Request::is('remote-commands*') ||
Request::is('power-mta-manager*') ||
Request::is('power-mta-config*') ||
Request::is('power-mta-queues*') ||
Request::is('install*') ||
Request::is('servers-status*') ||
Request::is('single-page-installer*') ||
Request::is('delivery-servers-interfaces-custom-vmtas*'))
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
        
            <li class="{{ Request::is('providers*') ? 'active' : '' }}">
                <a href="{!! route('providers.index') !!}"><i class="fa fa-plus-circle"></i><span>Providers</span></a>
            </li>
            
            <li class="{{ Request::is('domains*') ? 'active' : '' }}">
                <a href="{!! route('domains.index') !!}"><i class="fa fa-plus-circle"></i><span>Domains</span></a>
            </li>
            
            <li class="{{ Request::is('single-page-installer*') ? 'active' : '' }}">
                <a href="{!! url('/single-page-installer') !!}"><i class="fa fa-plus-circle"></i><span>Single Page Installer</span></a>
            </li>
            
            
            
            <li class="{{ Request::is('deliveryServers*') ? 'active' : '' }}">
                <a href="{!! route('deliveryServers.index') !!}"><i class="fa fa-plus-circle"></i><span>Delivery Servers</span></a>
            </li>
            
            <li class="{{ Request::is('deliveryServerInterfaces*') ? 'active' : '' }}">
                <a href="{!! route('deliveryServerInterfaces.index') !!}"><i class="fa fa-plus-circle"></i><span>Delivery Server Interfaces</span></a>
            </li>
    
            <li class="treeview menu-open" style="height: auto;">
              <a href="#"><i class="fa fa-plus-circle"></i> Advanced
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu" style="display: block;">
                    <li class="{{ Request::is('remote-commands*') ? 'active' : '' }}">
                        <a href="{!! url('/remote-commands') !!}"><i class="fa fa-plus-circle"></i><span>Remote Commands</span></a>
                    </li>
                    <li class="{{ Request::is('power-mta-config*') ? 'active' : '' }}">
                        <a href="{!! url('/power-mta-config') !!}"><i class="fa fa-plus-circle"></i><span>PowerMTA Config</span></a>
                    </li>
                    <li class="{{ Request::is('power-mta-manager*') ? 'active' : '' }}">
                        <a href="{!! url('/power-mta-manager') !!}"><i class="fa fa-plus-circle"></i><span>PowerMTA Manager</span></a>
                    </li>
            
                    <li class="{{ Request::is('power-mta-queues*') ? 'active' : '' }}">
                        <a href="{!! url('/power-mta-queues') !!}"><i class="fa fa-plus-circle"></i><span>PowerMTA Queues</span></a>
                    </li>
                    
                        <li class="{{ Request::is('install*') ? 'active' : '' }}">
                            <a href="{!! url('/install') !!}"><i class="fa fa-plus-circle"></i><span>Installation</span></a>
                        </li>
                    
                    <li class="{{ Request::is('servers-status*') ? 'active' : '' }}">
                        <a href="{!! url('/servers-status') !!}"><i class="fa fa-plus-circle"></i><span>Delivery Servers Status</span></a>
                    </li>
                  </ul>
            </li>

        
    
    </ul>
</li>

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

@if(Request::is('upload-creative-images*') || Request::is('files-manager*'))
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
        @if (auth()->user()->isAdmin())
            <li class="{{ Request::is('files-manager*') ? 'active' : '' }}">
                <a href="{!! url('/files-manager') !!}"><i class="fa fa-plus-circle"></i><span>Files manager</span></a>
            </li>
        @endif
    </ul>
</li>

@if(Request::is('emailCampaignStatistics*') 
|| Request::is('delivery-server-interface-statistics*') 
|| Request::is('email-lists*')
|| Request::is('warmup-schedules-statistics*'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-pie-chart" style="color:#225560;"></i>
        <span>Performance Reports</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">

        <li class="{{ Request::is('emailCampaignStatistics*') ? 'active' : '' }}">
            <a href="{!! route('emailCampaignStatistics.index') !!}"><i class="fa fa-plus-circle"></i><span>Email Campaigns</span></a>
        </li>

        <li class="{{ Request::is('delivery-server-interface-statistics*') ? 'active' : '' }}">
            <a href="{!! route('ds.stats.index') !!}"><i class="fa fa-plus-circle"></i><span>Deliverability</span></a>
        </li>
            
        <li class="{{ Request::is('email-lists*') ? 'active' : '' }}">
            <a href="{!! route('emailLists.statistics') !!}"><i class="fa fa-plus-circle"></i><span>Email Lists</span></a>
        </li>
        
        <!--<li class="{{ Request::is('warmup-schedules-statistics*') ? 'active' : '' }}">-->
        <!--    <a href="{!! route('dSInterfaceWarmUpSchedules.statistics') !!}"><i class="fa fa-plus-circle"></i><span>Interfaces Warm-Up</span></a>-->
        <!--</li>-->
        
    </ul>
</li>

<!--@if(Request::is('emailAccountConfigs*') || Request::is('emailAccounts*') || Request::is('emailMessageRepositories*'))-->
<!--<li class="treeview active menu-open" style="height: auto;">-->
<!--@else-->
<!--<li class="treeview" style="height: auto;">-->
<!--@endif-->
<!--    <a href="#">-->
<!--        <i class="fa fa-anchor" style="color:#33202A;"></i>-->
<!--        <span>Resources</span>-->
<!--        <span class="pull-right-container">-->
<!--            <i class="fa fa-angle-left pull-right"></i>-->
<!--        </span>-->
<!--    </a>-->
<!--    <ul class="treeview-menu">-->
<!--        <li class="{{ Request::is('emailAccountConfigs*') ? 'active' : '' }}">-->
<!--            <a href="{!! route('emailAccountConfigs.index') !!}"><i class="fa fa-plus-circle"></i><span>Email Account Configs</span></a>-->
<!--        </li>-->

<!--        <li class="{{ Request::is('emailAccounts*') ? 'active' : '' }}">-->
<!--            <a href="{!! route('emailAccounts.index') !!}"><i class="fa fa-plus-circle"></i><span>Email Accounts</span></a>-->
<!--        </li>-->

<!--        <li class="{{ Request::is('emailMessageRepositories*') ? 'active' : '' }}">-->
<!--            <a href="{!! route('emailMessageRepositories.index') !!}"><i class="fa fa-plus-circle"></i><span>Message Repositories</span></a>-->
<!--        </li>-->
<!--    </ul>-->
<!--</li>-->

@if(Request::is('email-inbound*') || 
Request::is('config-collector*') || 
Request::is('tools*') || 
Request::is('bitly-api') ||
Request::is('receivedMessages*') ||
Request::is('notes*') ||
Request::is('apps*'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-cubes" style="color:#2E97C5;"></i>
        <span>Apps & Tools</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        <li class="{{ Request::is('apps*') ? 'active' : '' }}">
            <a href="{!! route('apps.index') !!}"><i class="fa fa-plus-circle"></i><span>Apps</span></a>
        </li>
        
        <li class="{{ Request::is('notes*') ? 'active' : '' }}">
            <a href="{{ route('notes.index') }}"><i class="fa fa-plus-circle"></i><span>Notes</span></a>
        </li>
        
        <!--<li class="{{ Request::is('email-inbound*') ? 'active' : '' }}">-->
        <!--    <a href="{!! url('/email-inbound') !!}"><i class="fa fa-plus-circle"></i><span>Email Inbound</span></a>-->
        <!--</li>-->
        
        <!--<li class="{{ Request::is('config-collector*') ? 'active' : '' }}">-->
        <!--    <a href="{!! url('/config-collector') !!}"><i class="fa fa-plus-circle"></i><span>Configs collector</span></a>-->
        <!--</li>-->
        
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
        
        <li class="{{ Request::is('receivedMessages*') ? 'active' : '' }}">
            <a href="{!! route('receivedMessages.index') !!}"><i class="fa fa-plus-circle"></i><span>Received Messages</span></a>
        </li>
                
    </ul>
</li>

@if(Request::is('application-settings*') || Request::is('blackLists*'))
<li class="treeview active menu-open" style="height: auto;">
@else
<li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-cogs" style="color:#2CA58D;"></i>
        <span>Settings</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">
        
        @if (auth()->user()->isAdmin())
        
            <li class="{{ Request::is('application-settings*') ? 'active' : '' }}">
                <a href="{!! url('/application-settings') !!}"><i class="fa fa-plus-circle"></i><span>Application</span></a>
            </li>
    
            <li class="{{ Request::is('blackLists*') ? 'active' : '' }}">
                <a href="{!! route('blackLists.index') !!}"><i class="fa fa-plus-circle"></i><span>Black Lists</span></a>
            </li>
        @endif

    </ul>
</li>

@if(Request::is('dSInterfaceWarmUpSchedules*') || 
Request::is('tagManagers*') || 
Request::is('autoResponders*') ||
Request::is('splitTests*'))
    <li class="treeview active menu-open" style="height: auto;">
@else
    <li class="treeview" style="height: auto;">
@endif
    <a href="#">
        <i class="fa fa-android" style="color:#364156;"></i>
        <span>Automation</span>
        <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
        </span>
    </a>
    <ul class="treeview-menu">

        <!--<li class="{{ Request::is('dSInterfaceWarmUpSchedules*') ? 'active' : '' }}">-->
        <!--    <a href="{!! route('dSInterfaceWarmUpSchedules.index') !!}"><i class="fa fa-plus-circle"></i><span>Warm Up Schedules</span></a>-->
        <!--</li>-->
        
        <li class="{{ Request::is('splitTests*') ? 'active' : '' }}">
            <a href="{{ route('splitTests.index') }}"><i class="fa fa-plus-circle"></i><span>Split Tests</span></a>
        </li>
        
        <li class="{{ Request::is('tagManagers*') ? 'active' : '' }}">
            <a href="{!! route('tagManagers.index') !!}"><i class="fa fa-plus-circle"></i><span>Tags Managers</span></a>
        </li>
        
        <li class="{{ Request::is('autoResponders*') ? 'active' : '' }}">
            <a href="{!! route('autoResponders.index') !!}"><i class="fa fa-plus-circle"></i><span>Auto Responders</span></a>
        </li>

    </ul>
</li>


@if (auth()->user()->isAdmin())
    @if(Request::is('users*') || Request::is('user-resources*') || Request::is('security*') || Request::is('telescope/requests*'))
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
            
            <li class="{{ Request::is('users*') ? 'active' : '' }}">
                <a href="{!! route('users.index') !!}"><i class="fa fa-plus-circle"></i><span> Accounts</span></a>
            </li>
            
             <li class="{{ Request::is('telescope/requests*') ? 'active' : '' }}">
                <a href="{!! url('/telescope/requests') !!}"><i class="fa fa-plus-circle"></i><span>Telescope</span></a>
            </li>
            
        </ul>
    </li>
@endif

