<!-- Left Sidebar - style you can find in sidebar.scss  -->

<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ url('/') }}" class="app-brand-link">
      </a>
      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>
   <div class="menu-inner-shadow"></div>
   <ul class="menu-inner py-1">
      <li class="menu-item"> <a href="{{ route('website') }}" class="menu-link" target="_blank"><i
               class="menu-icon tf-icons bx bx-globe"></i>
            <div data-i18n="Visit Site">Visit Site</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}"> <a
            href="{{ route('admin-dashboard') }}" class="menu-link"><i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Dashboard">Dashboard</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-leads') || request()->routeIs('admin-franchise-leads') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="Leads">Leads</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-leads') ? 'active' : '' }}">
               <a href="{{ route('admin-leads') }}" class="menu-link">
                  <div data-i18n="Leads">Leads</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-franchise-leads') ? 'active' : '' }}">
               <a href="{{ route('admin-franchise-leads') }}" class="menu-link">
                  <div data-i18n="Franchise Leads">Franchise Leads</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-pages') ? 'active' : '' }}">
         <a href="{{ route('admin-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Page">Pages</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-ad-pages') ? 'active' : '' }}">
         <a href="{{ route('admin-ad-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Ad Page">Ad Pages</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-lam-pages') ? 'active' : '' }}">
         <a href="{{ route('admin-lam-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Lam Page">Lam Page</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-media') ? 'active' : '' }}">
         <a href="{{ route('admin-media') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-image"></i>
            <div data-i18n="Media Library">Media Library</div>
         </a>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-courses') || request()->routeIs('admin-course-type') || request()->routeIs('admin-tags') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="Courses">Courses</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-courses') ? 'active' : '' }}">
               <a href="{{ route('admin-courses') }}" class="menu-link">
                  <div data-i18n="Notifications">Courses</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-course-type') ? 'active' : '' }}">
               <a href="{{ route('admin-course-type') }}" class="menu-link">
                  <div data-i18n="Notifications">Category</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-tags') ? 'active' : '' }}">
               <a href="{{ route('admin-tags') }}" class="menu-link">
                  <div data-i18n="Notifications">Tags</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-locations') ? 'active' : '' }}">
         <a href="{{ route('admin-locations') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-map"></i>
            <div data-i18n="Locations">Locations</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-pincodes*') ? 'active' : '' }}">
         <a href="{{ route('admin-pincodes') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-map-pin"></i>
            <div data-i18n="Pincodes">Pincodes</div>
         </a>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-centers*') || request()->routeIs('admin-buckets*') || request()->routeIs('admin-lam-centers*') || request()->routeIs('admin-reviews*') || request()->routeIs('admin-sync-posts*') || request()->routeIs('admin-gmb-posts*') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-home"></i>
            <div data-i18n="Centers">Centers</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-centers') ? 'active' : '' }}">
               <a href="{{ route('admin-centers') }}" class="menu-link">
                  <div data-i18n="Centers">Centers</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-buckets') ? 'active' : '' }}">
               <a href="{{ route('admin-buckets') }}" class="menu-link">
                  <div data-i18n="Buckets">Buckets</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-lam-centers') ? 'active' : '' }}">
               <a href="{{ route('admin-lam-centers') }}" class="menu-link">
                  <div data-i18n="API Centers">API Centers</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-reviews*') ? 'active' : '' }}">
               <a href="{{ route('admin-reviews') }}" class="menu-link">
                  <div data-i18n="Google Reviews">Google Reviews</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-gmb-posts*') ? 'active' : '' }}">
               <a href="{{ route('admin-gmb-posts') }}" class="menu-link">
                  <div data-i18n="GMB Posts">GMB Posts</div>
               </a>
            </li>
         </ul>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-post-schedulers*') || request()->routeIs('admin-*-post-scheduler*') || request()->routeIs('admin-add-post-analysis') || request()->routeIs('admin-post-scheduler-competitor-analysis*') || request()->routeIs('admin-post-scheduler-settings*') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-calendar-event"></i>
            <div data-i18n="Post Scheduler">Post Scheduler</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-post-schedulers') ? 'active' : '' }}">
               <a href="{{ route('admin-post-schedulers') }}" class="menu-link">
                  <div data-i18n="All Schedules">All Schedules</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-add-post-analysis') ? 'active' : '' }}">
               <a href="{{ route('admin-add-post-analysis') }}" class="menu-link">
                  <div data-i18n="Analysis">Analysis</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-post-scheduler-competitor-analysis*') ? 'active' : '' }}">
               <a href="{{ route('admin-post-scheduler-competitor-analysis') }}" class="menu-link">
                  <div data-i18n="Competitor Analysis">Competitor Analysis</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-add-post-scheduler') ? 'active' : '' }}">
               <a href="{{ route('admin-add-post-scheduler') }}" class="menu-link">
                  <div data-i18n="Add New">Add New</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-trash-post-schedulers') ? 'active' : '' }}">
               <a href="{{ route('admin-trash-post-schedulers') }}" class="menu-link">
                  <div data-i18n="Trash">Trash</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-post-scheduler-settings') ? 'active' : '' }}">
               <a href="{{ route('admin-post-scheduler-settings') }}" class="menu-link">
                  <div data-i18n="Settings">Settings</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-ai-chat*') ? 'active' : '' }}">
         <a href="{{ route('admin-ai-chat') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-bot"></i>
            <div data-i18n="Chat with AI">Chat with AI</div>
         </a>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-events') || request()->routeIs('admin-event-types') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-star"></i>
            <div data-i18n="Events">Events</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-events') ? 'active' : '' }}">
               <a href="{{ route('admin-events') }}" class="menu-link">
                  <div data-i18n="Events">Events</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-event-types') ? 'active' : '' }}">
               <a href="{{ route('admin-event-types') }}" class="menu-link">
                  <div data-i18n="Event Type">Event Type</div>
               </a>
            </li>
         </ul>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-faq-categories') || request()->routeIs('admin-faqs') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-chat"></i>
            <div data-i18n="Faqs">Faqs</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-faq-categories') ? 'active' : '' }}">
               <a href="{{ route('admin-faq-categories') }}" class="menu-link">
                  <div data-i18n="Notifications">Categories</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-faqs') ? 'active' : '' }}">
               <a href="{{ route('admin-faqs') }}" class="menu-link">
                  <i class="menu-icon tf-icons bx bx-chat"></i>
                  <div data-i18n="Faqs">Faqs</div>
               </a>
            </li>
         </ul>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-placements') || request()->routeIs('admin-import-placement') ? 'active open' : '' }}">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-briefcase"></i>
            <div data-i18n="Placements">Placements</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('admin-placements') ? 'active' : '' }}">
               <a href="{{ route('admin-placements') }}" class="menu-link">
                  <div data-i18n="Placements">Placements</div>
               </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin-import-placement') ? 'active' : '' }}">
               <a href="{{ route('admin-import-placement') }}" class="menu-link">
                  <div data-i18n="Import">Import</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-testimonials') ? 'active' : '' }}">
         <a href="{{ route('admin-testimonials') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Testimonials">Testimonials</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-news') ? 'active' : '' }}">
         <a href="{{ route('admin-news') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-news"></i>
            <div data-i18n="News">News</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-recruiters') ? 'active' : '' }}">
         <a href="{{ route('admin-recruiters') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home"></i>
            <div data-i18n="Recruiters">Recruiters</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-blogs') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-message-edit"></i>
            <div data-i18n="Blog">Blogs</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-brochures') ? 'active' : '' }}">
         <a href="{{ route('admin-brochures') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Brochures">Brochures</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-contacts') ? 'active' : '' }}">
         <a href="{{ route('admin-contacts') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-message"></i>
            <div data-i18n="Message">Message Box</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-settings') ? 'active' : '' }}">
         <a href="{{ route('admin-settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
            <div data-i18n="Settings">Settings</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-qrcode') ? 'active' : '' }}">
         <a href="{{ route('admin-qrcode') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-qr"></i>
            <div data-i18n="QR Code">QR Code</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-custom-fields') ? 'active' : '' }}">
         <a href="{{ route('admin-custom-fields') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-grid-alt"></i>
            <div data-i18n="Custom Fields">Custom Fields</div>
         </a>
      </li>

      <li class="menu-item {{ request()->routeIs('admin-file-manager') ? 'active' : '' }}">
         <a href="{{ route('admin-file-manager') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-folder-open"></i>
            <div data-i18n="FileManager">File Manager</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-dynamic-forms') || request()->routeIs('admin-add-dynamic-form') || request()->routeIs('admin-edit-dynamic-form') ? 'active' : '' }}">
         <a href="{{ route('admin-dynamic-forms') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-layout"></i>
            <div data-i18n="Dynamic Forms">Dynamic Forms</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-employability-tests*') || request()->routeIs('admin-add-employability-test') || request()->routeIs('admin-manage-employability-questions') ? 'active' : '' }}">
         <a href="{{ route('admin-employability-tests') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-select-multiple"></i>
            <div data-i18n="Employability Tests">Employability Tests</div>
         </a>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-menus') || request()->routeIs('admin-add-menu') || request()->routeIs('admin-view-menu') || request()->routeIs('admin-menu-builder') ? 'active' : '' }}">
         <a href="{{ route('admin-menus') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-list-ul"></i>
            <div data-i18n="Menus">Menus</div>
         </a>
      </li>
      @if(auth()->user()->hasRole('super-admin'))
         <li
            class="menu-item {{ request()->routeIs('admin-roles') || request()->routeIs('admin-permissions') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
               <i class="menu-icon icon-base bx bx-check-shield"></i>
               <div data-i18n="Roles &amp; Permissions">Roles &amp; Permissions</div>
            </a>
            <ul class="menu-sub">
               <li class="menu-item {{ request()->routeIs('admin-roles') ? 'active' : '' }}">
                  <a href="{{ route('admin-roles') }}" class="menu-link">
                     <div data-i18n="Roles">Roles</div>
                  </a>
               </li>
               <li class="menu-item {{ request()->routeIs('admin-permissions') ? 'active' : '' }}">
                  <a href="{{ route('admin-permissions') }}" class="menu-link">
                     <div data-i18n="Permission">Permissions</div>
                  </a>
               </li>
            </ul>
         </li>
      @endif


      <li class="menu-item {{ request()->is('administrator/affiliate-users*') ? 'active open' : '' }}">
         <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons mdi mdi-face"></i>
            <div data-i18n="Affiliate Users">Affiliate Users</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->is('administrator/affiliate-users*') ? 'active' : '' }}"><a
                  href="{{ url('administrator/affiliate-users') }}" class="menu-link">
                  <div data-i18n="All Affiliate Users">All Affiliate Users</div>
               </a></li>
         </ul>
      </li>
      <li class="menu-item {{ request()->is('administrator/enquires*') ? 'active open' : '' }}">
         <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons mdi mdi-face"></i>
            <div data-i18n="Pink Form Enquires">Pink Form Enquires</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->is('administrator/enquires*') ? 'active' : '' }}"><a
                  href="{{ url('administrator/enquires') }}" class="menu-link">
                  <div data-i18n="All Enquiries">All Enquiries</div>
               </a></li>
         </ul>
      </li>
      <li
         class="menu-item {{ request()->is('administrator/lead-refer*') || request()->is('administrator/transfar-lead*') ? 'active open' : '' }}">
         <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons mdi mdi-face"></i>
            <div data-i18n="Lead Refer">Lead Refer</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->is('administrator/lead-refer*') ? 'active' : '' }}"><a
                  href="{{ url('administrator/lead-refer') }}" class="menu-link">
                  <div data-i18n="Recived Leads">Recived Leads</div>
               </a></li>
            <li class="menu-item {{ request()->is('administrator/transfar-lead*') ? 'active' : '' }}"><a
                  href="{{ url('administrator/transfar-lead') }}" class="menu-link">
                  <div data-i18n="Transfer New Lead">Transfer New Lead</div>
               </a></li>
         </ul>
      </li>
      <li
         class="menu-item {{ request()->is('administrator/upload-leads*') || request()->is('administrator/backlog-leads*') ? 'active open' : '' }}">
         <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons mdi mdi-face"></i>
            <div data-i18n="Lead Refer">Lead Refer</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item {{ request()->is('administrator/upload-leads*') ? 'active' : '' }}"><a
                  href="{{ url('administrator/upload-leads') }}" class="menu-link">
                  <div data-i18n="All Leads">All Leads</div>
               </a></li>
         </ul>
      </li>
   </ul>
</aside>
<!-- / Menu -->