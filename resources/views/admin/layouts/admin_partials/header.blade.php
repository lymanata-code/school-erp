@php
    $user = auth()->user();
    $currentLocale = app()->getLocale();
    $branches = $user?->branches()->get() ?? collect();
    $currentBranchId = session('current_branch_id');
@endphp

<header class="top-header">
  <nav class="navbar navbar-expand">
    <div class="mobile-toggle-icon d-xl-none">
      <i class="bi bi-list"></i>
    </div>

    <div class="top-navbar d-none d-xl-block">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.dashboard') }}">@t('admin.dashboard')</a>
        </li>
      </ul>
    </div>

    <div class="search-toggle-icon d-xl-none ms-auto">
      <i class="bi bi-search"></i>
    </div>

    <form class="searchbar d-none d-xl-flex ms-auto" onsubmit="return false;">
      <div class="position-absolute top-50 translate-middle-y search-icon ms-3"><i class="bi bi-search"></i></div>
      <input class="form-control" type="text" placeholder="{{ __('admin.search_placeholder') }}"
             data-i18n-attr="placeholder" data-i18n-attr-key="admin.search_placeholder">
      <div class="position-absolute top-50 translate-middle-y d-block d-xl-none search-close-icon"><i class="bi bi-x-lg"></i></div>
    </form>

    <div class="top-navbar-right ms-3">
      <ul class="navbar-nav align-items-center">

        {{-- Branch picker --}}
        @if ($user && $branches->count() > 0)
          <li class="nav-item dropdown me-2">
            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-building"></i>
              <span class="d-none d-sm-inline ms-1">
                {{ $branches->firstWhere('id', $currentBranchId)?->name ?? __('admin.current_branch') }}
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li class="px-3 pt-2 pb-1 text-muted small">@t('admin.current_branch')</li>
              @foreach ($branches as $branch)
                <li>
                  <form method="POST" action="{{ route('admin.branch.switch') }}">
                    @csrf
                    <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between">
                      <span>{{ $branch->name }}</span>
                      @if ($currentBranchId == $branch->id)
                        <i class="bi bi-check2 text-success"></i>
                      @endif
                    </button>
                  </form>
                </li>
              @endforeach
            </ul>
          </li>
        @endif

        {{-- Language switcher (no page refresh) --}}
        <li class="nav-item dropdown me-2" x-data>
          <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-translate"></i>
            <span class="d-none d-sm-inline ms-1">
              {{ $currentLocale === 'km' ? '​ខ្មែរ' : 'English' }}
            </span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a href="#" class="dropdown-item @if ($currentLocale === 'en') active @endif"
                 @click.prevent="window.SchoolERP.setLocale('en')">
                <i class="bi bi-globe me-2"></i> English
              </a>
            </li>
            <li>
              <a href="#" class="dropdown-item @if ($currentLocale === 'km') active @endif"
                 @click.prevent="window.SchoolERP.setLocale('km')">
                <i class="bi bi-globe me-2"></i> ខ្មែរ
              </a>
            </li>
          </ul>
        </li>

        {{-- User dropdown --}}
        <li class="nav-item dropdown dropdown-large">
          <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
            <div class="user-setting d-flex align-items-center gap-1">
              <img src="{{ $user?->avatar ?: asset('assets/backend/assets/images/avatars/avatar-1.png') }}"
                   class="user-img" alt="">
              <div class="user-name d-none d-sm-block">{{ $user?->name ?? 'Guest' }}</div>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="#">
                <div class="d-flex align-items-center">
                  <img src="{{ $user?->avatar ?: asset('assets/backend/assets/images/avatars/avatar-1.png') }}"
                       alt="" class="rounded-circle" width="60" height="60">
                  <div class="ms-3">
                    <h6 class="mb-0 dropdown-user-name">{{ $user?->name ?? 'Guest' }}</h6>
                    <small class="mb-0 dropdown-user-designation text-secondary">
                      {{ $user?->user_type ?? '' }}
                    </small>
                  </div>
                </div>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="#">
                <div class="d-flex align-items-center">
                  <div class="setting-icon"><i class="bi bi-person-fill"></i></div>
                  <div class="setting-text ms-3"><span>@t('admin.profile')</span></div>
                </div>
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="#">
                <div class="d-flex align-items-center">
                  <div class="setting-icon"><i class="bi bi-gear-fill"></i></div>
                  <div class="setting-text ms-3"><span>@t('admin.settings')</span></div>
                </div>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="dropdown-item" type="submit">
                  <div class="d-flex align-items-center">
                    <div class="setting-icon"><i class="bi bi-box-arrow-right"></i></div>
                    <div class="setting-text ms-3"><span>@t('admin.logout')</span></div>
                  </div>
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>
