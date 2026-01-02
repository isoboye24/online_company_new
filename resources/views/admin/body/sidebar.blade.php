<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('backend/assets/images/logo-light.png') }}" alt="" height="24">
                    </span>
                </a>
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('backend/assets/images/logo-dark.png') }}" alt="" height="24">
                    </span>
                </a>
            </div>

            <ul id="side-menu">

                <li class="menu-title">Menu</li>

                <li>
                    <a href="{{route('dashboard')}}" class="tp-link">
                        <i data-feather="home"></i>
                        <span> Dashboard </span>
                    </a>
                </li>
                <li class="menu-title">Pages</li>

                <!-- Review -->
                <li>
                    <a href="#sidebarAuth" data-bs-toggle="collapse">
                        <i data-feather="twitch"></i>
                        <span> Reviews Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAuth">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.reviews.index') }}" class="tp-link">All Reviews</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Slider -->
                <li>
                    <a href="#sidebarError" data-bs-toggle="collapse">
                        <i data-feather="alert-octagon"></i>
                        <span> Slider Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarError">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.sliders.index') }}" class="tp-link">All Sliders</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Feature -->
                <li>
                    <a href="#features" data-bs-toggle="collapse">
                        <i data-feather="star"></i>
                        <span> Features Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="features">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.features.index') }}" class="tp-link">All Features</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Clarify -->
                <li>
                    <a href="#Clarifies" data-bs-toggle="collapse">
                        <i data-feather="monitor"></i>
                        <span> Clarifies Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="Clarifies">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.clarifies.index') }}" class="tp-link">All Clarifies</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.backend.clarify_list_items.index') }}" class="tp-link">All
                                    Clarifies List Items</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Financial updates -->
                <li>
                    <a href="#FinancialUpdates" data-bs-toggle="collapse">
                        <i data-feather="dollar-sign"></i>
                        <span>Financial Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="FinancialUpdates">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.financial_updates.index') }}" class="tp-link">All
                                    Financial Updates</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.backend.financial_update_list_items.index') }}"
                                    class="tp-link">All
                                    Financial Update List Items</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Usability -->
                <li>
                    <a href="#Usability" data-bs-toggle="collapse">
                        <i data-feather="activity"></i>
                        <span>Usabilities Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="Usability">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.usabilities.index') }}" class="tp-link">All
                                    Usabilities
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.backend.usability_list_items.index') }}" class="tp-link">All
                                    Usability Connect List
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- FAQ -->
                <li>
                    <a href="#faq" data-bs-toggle="collapse">
                        <i data-feather="help-circle"></i>
                        <span>FAQ Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="faq">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.faqs.index') }}" class="tp-link">All FAQs
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Money management -->
                <li>
                    <a href="#app" data-bs-toggle="collapse">
                        <i data-feather="bar-chart"></i>
                        <span>Money Mgts Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="app">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.money_managements.index') }}" class="tp-link">All Money
                                    Mgts
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Team -->
                <li>
                    <a href="#team" data-bs-toggle="collapse">
                        <i data-feather="user-plus"></i>
                        <span>Team Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="team">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.teams.index') }}" class="tp-link">All Teams
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- About page -->
                <li>
                    <a href="#aboutPage" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span>About Page Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="aboutPage">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.about_missions.index') }}" class="tp-link">All
                                    About Mission
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.backend.core_values.index') }}" class="tp-link">All Core Values
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.backend.core_value_list_items.index') }}" class="tp-link">All
                                    Core Value List Items
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Blog page -->
                <li>
                    <a href="#blog" data-bs-toggle="collapse">
                        <i data-feather="list"></i>
                        <span>Blog Page Setup </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="blog">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.backend.blog_categories.index') }}" class="tp-link">
                                    Blog Categories
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>




                <li class="menu-title mt-2">General</li>

                <li>
                    <a href="#sidebarBaseui" data-bs-toggle="collapse">
                        <i data-feather="package"></i>
                        <span> Components </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarBaseui">
                        <ul class="nav-second-level">
                            <li>
                                <a href="ui-accordions.html" class="tp-link">Accordions</a>
                            </li>
                            <li>
                                <a href="ui-alerts.html" class="tp-link">Alerts</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="widgets.html" class="tp-link">
                        <i data-feather="aperture"></i>
                        <span> Widgets </span>
                    </a>
                </li>

                <li>
                    <a href="#sidebarAdvancedUI" data-bs-toggle="collapse">
                        <i data-feather="cpu"></i>
                        <span> Extended UI </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAdvancedUI">
                        <ul class="nav-second-level">
                            <li>
                                <a href="extended-carousel.html" class="tp-link">Carousel</a>
                            </li>
                            <li>
                                <a href="extended-notifications.html" class="tp-link">Notifications</a>
                            </li>
                            <li>
                                <a href="extended-offcanvas.html" class="tp-link">Offcanvas</a>
                            </li>
                            <li>
                                <a href="extended-range-slider.html" class="tp-link">Range Slider</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>