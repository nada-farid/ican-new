<nav class="md:right-0 md:block md:fixed md:top-0 md:bottom-0 md:overflow-y-auto md:flex-row md:flex-nowrap md:overflow-hidden shadow-xl bg-white flex flex-wrap items-center justify-between relative md:w-64 z-10 py-4 px-6">
    <div class="md:flex-col md:items-stretch md:min-h-full md:flex-nowrap px-0 flex flex-wrap items-center justify-between w-full mx-auto">
        <button class="cursor-pointer text-black opacity-50 md:hidden px-3 py-1 text-xl leading-none bg-transparent rounded border border-solid border-transparent" type="button" onclick="toggleNavbar('example-collapse-sidebar')">
            <i class="fas fa-bars"></i>
        </button>
        <a class="md:block text-left md:pb-2 text-blueGray-700 mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold p-4 px-0" href="{{ route('admin.home') }}">
            <img src="{{ $setting->logo->first('url')  ?? asset('frontend/assets/images/logo.png') }}" alt="logo" class="w-10 h-10">
        </a>
        <div class="md:flex md:flex-col md:items-stretch md:opacity-100 md:relative md:mt-4 md:shadow-none shadow absolute top-0 left-0 right-0 z-40 overflow-y-auto overflow-x-hidden h-auto items-center flex-1 rounded hidden" id="example-collapse-sidebar">
            <div class="md:min-w-full md:hidden block pb-4 mb-4 border-b border-solid border-blueGray-300">
                <div class="flex flex-wrap">
                    <div class="w-6/12">
                        <a class="md:block text-left md:pb-2 text-blueGray-700 mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold p-4 px-0" href="{{ route('frontend.home') }}">
                           <img src="{{ $setting->logo->first('url')  ?? asset('frontend/assets/images/logo.png') }}" alt="logo" class="w-10 h-10">
                        </a>
                    </div>
                    <div class="w-6/12 flex justify-end">
                        <button type="button" class="cursor-pointer text-black opacity-50 md:hidden px-3 py-1 text-xl leading-none bg-transparent rounded border border-solid border-transparent" onclick="toggleNavbar('example-collapse-sidebar')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>



            <!-- Divider -->
            <div class="flex md:hidden">
                @if(file_exists(app_path('Http/Livewire/LanguageSwitcher.php')))
                    <livewire:language-switcher />
                @endif
            </div>
            <hr class="mb-6 md:min-w-full" />
            <!-- Heading -->

            <ul class="md:flex-col md:min-w-full flex flex-col list-none">
                <li class="items-center">
                    <a href="{{ route("admin.home") }}" class="{{ request()->is("admin") ? "sidebar-nav-active" : "sidebar-nav" }}">
                        <i class="fas fa-tv"></i>
                        {{ trans('global.dashboard') }}
                    </a>
                </li>

                @can('user_management_access')
                    <li class="items-center">
                        <a class="has-sub {{ request()->is("admin/permissions*")||request()->is("admin/roles*")||request()->is("admin/users*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="#" onclick="window.openSubNav(this)">
                            <i class="fa-fw fas c-sidebar-nav-icon fa-users">
                            </i>
                            {{ trans('cruds.userManagement.title') }}
                        </a>
                        <ul class="ml-4 subnav hidden">
                            @can('permission_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/permissions*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.permissions.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-unlock-alt">
                                        </i>
                                        {{ trans('cruds.permission.title') }}
                                    </a>
                                </li>
                            @endcan
                            @can('role_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/roles*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.roles.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-briefcase">
                                        </i>
                                        {{ trans('cruds.role.title') }}
                                    </a>
                                </li>
                            @endcan
                            @can('user_access')
                                <li class="items-center">
                                    <a class="{{ request()->is("admin/users*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.users.index") }}">
                                        <i class="fa-fw c-sidebar-nav-icon fas fa-user">
                                        </i>
                                        {{ trans('cruds.user.title') }}
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                @can('slider_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/sliders*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.sliders.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-image">
                            </i>
                            {{ trans('cruds.slider.title') }}
                        </a>
                    </li>
                @endcan
                @can('care_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/cares*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.cares.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon far fa-caret-square-down">
                            </i>
                            {{ trans('cruds.care.title') }}
                        </a>
                    </li>
                @endcan
                @can('user_alert_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/user-alerts*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.user-alerts.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-bell">
                            </i>
                            {{ trans('cruds.userAlert.title') }}
                        </a>
                    </li>
                @endcan
                @can('category_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/categories*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.categories.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-align-justify">
                            </i>
                            {{ trans('cruds.category.title') }}
                        </a>
                    </li>
                @endcan
                @can('offer_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/offers*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.offers.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-plane-departure">
                            </i>
                            {{ trans('cruds.offer.title') }}
                        </a>
                    </li>
                @endcan
                @can('story_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/stories*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.stories.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-newspaper">
                            </i>
                            {{ trans('cruds.story.title') }}
                        </a>
                    </li>
                @endcan
                @can('honor_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/honors*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.honors.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-award">
                            </i>
                            {{ trans('cruds.honor.title') }}
                        </a>
                    </li>
                @endcan
                @can('honor_objective_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/honor-objectives*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.honor-objectives.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-file-medical">
                            </i>
                            {{ trans('cruds.honorObjective.title') }}
                        </a>
                    </li>
                @endcan
                @can('honor_system_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/honor-systems*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.honor-systems.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-align-left">
                            </i>
                            {{ trans('cruds.honorSystem.title') }}
                        </a>
                    </li>
                @endcan
                @can('fq_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/fqs*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.fqs.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-question-circle">
                            </i>
                            {{ trans('cruds.fq.title') }}
                        </a>
                    </li>
                @endcan
                @can('contact_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/contacts*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.contacts.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-phone">
                            </i>
                            {{ trans('cruds.contact.title') }}
                        </a>
                    </li>
                @endcan
                @can('comment_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/comments*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.comments.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-comment-alt">
                            </i>
                            {{ trans('cruds.comment.title') }}
                        </a>
                    </li>
                @endcan
                @can('like_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/likes*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.likes.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon far fa-thumbs-up">
                            </i>
                            {{ trans('cruds.like.title') }}
                        </a>
                    </li>
                @endcan
                @can('setting_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/settings*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.settings.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-cogs">
                            </i>
                            {{ trans('cruds.setting.title') }}
                        </a>
                    </li>
                @endcan
                @can('dont_we_do_access')
                    <li class="items-center">
                        <a class="{{ request()->is("admin/dont-we-dos*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.dont-we-dos.index") }}">
                            <i class="fa-fw c-sidebar-nav-icon fas fa-times">
                            </i>
                            {{ trans('cruds.dontWeDo.title') }}
                        </a>
                    </li>
                @endcan
                <li class="items-center">
                    <a class="{{ request()->is("admin/messages*") ? "sidebar-nav-active" : "sidebar-nav" }}" href="{{ route("admin.messages.index") }}">
                        <i class="far fa-fw fa-envelope c-sidebar-nav-icon">
                        </i>
                        {{ __('global.messages') }}
                        @if($unreadConversations['all'])
                            <span class="text-xs bg-rose-500 text-white px-2 py-1 rounded-xl font-bold float-right">
                                {{ $unreadConversations['all'] }}
                            </span>
                        @endif
                    </a>
                </li>


                @if(file_exists(app_path('Http/Controllers/Auth/UserProfileController.php')))
                    @can('auth_profile_edit')
                        <li class="items-center">
                            <a href="{{ route("profile.show") }}" class="{{ request()->is("profile") ? "sidebar-nav-active" : "sidebar-nav" }}">
                                <i class="fa-fw c-sidebar-nav-icon fas fa-user-circle"></i>
                                {{ trans('global.my_profile') }}
                            </a>
                        </li>
                    @endcan
                @endif

                <li class="items-center">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logoutform').submit();" class="sidebar-nav">
                        <i class="fa-fw fas fa-sign-out-alt"></i>
                        {{ trans('global.logout') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>