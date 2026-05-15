@php
    $u = auth()->user();
    $can = fn(string $perm) => $u && ($u->isSuperAdmin() || \Illuminate\Support\Facades\Gate::forUser($u)->allows($perm));
@endphp

<aside class="sidebar-wrapper" data-simplebar="true">
  <div class="sidebar-header">
    <div>
      <img src="{{ asset('assets/backend/assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
    </div>
    <div>
      <h4 class="logo-text">@t('admin.app_name')</h4>
    </div>
    <div class="toggle-icon ms-auto"><i class="bi bi-chevron-double-left"></i></div>
  </div>

  <!--navigation-->
  <ul class="metismenu" id="menu">

    <li class="@if (request()->routeIs('admin.dashboard')) mm-active @endif">
      <a href="{{ route('admin.dashboard') }}">
        <div class="parent-icon"><i class="bi bi-house-door"></i></div>
        <div class="menu-title">@t('admin.dashboard')</div>
      </a>
    </li>

    <li class="menu-label">@t('admin.organization')</li>
    <li>
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-building"></i></div>
        <div class="menu-title">@t('admin.organization')</div>
      </a>
      <ul>
        @if ($can('companies.view'))
          <li><a href="{{ route('admin.companies.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.companies')</a></li>
        @endif
        @if ($can('branches.view'))
          <li><a href="{{ route('admin.branches.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.branches')</a></li>
        @endif
        @if ($can('departments.view'))
          <li><a href="{{ route('admin.departments.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.departments')</a></li>
        @endif
        @if ($can('rooms.view'))
          <li><a href="{{ route('admin.rooms.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.rooms')</a></li>
        @endif
        @if ($can('shifts.view'))
          <li><a href="{{ route('admin.school-shifts.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.shifts')</a></li>
        @endif
      </ul>
    </li>

    <li class="menu-label">@t('admin.access_control')</li>
    <li>
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-shield-lock"></i></div>
        <div class="menu-title">@t('admin.access_control')</div>
      </a>
      <ul>
        @if ($can('users.view'))
          <li><a href="{{ route('admin.users.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.users')</a></li>
        @endif
        @if ($can('roles.view'))
          <li><a href="{{ route('admin.roles.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.roles')</a></li>
        @endif
        @if ($can('permissions.view'))
          <li><a href="{{ route('admin.permissions.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.permissions')</a></li>
        @endif
      </ul>
    </li>

    <li class="menu-label">@t('admin.academics')</li>
    <li>
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-mortarboard"></i></div>
        <div class="menu-title">@t('admin.academics')</div>
      </a>
      <ul>
        @if ($can('academic_years.view'))
          <li><a href="{{ route('admin.academic-years.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.academic_years')</a></li>
        @endif
        @if ($can('terms.view'))
          <li><a href="{{ route('admin.terms.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.terms')</a></li>
        @endif
        @if ($can('education_levels.view'))
          <li><a href="{{ route('admin.education-levels.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.education_levels')</a></li>
        @endif
        @if ($can('classes.view'))
          <li><a href="{{ route('admin.classes.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.classes')</a></li>
        @endif
        @if ($can('sections.view'))
          <li><a href="{{ route('admin.sections.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.sections')</a></li>
        @endif
        @if ($can('subjects.view'))
          <li><a href="{{ route('admin.subjects.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.subjects')</a></li>
        @endif
      </ul>
    </li>

    <li class="menu-label">@t('admin.people')</li>
    <li>
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-people"></i></div>
        <div class="menu-title">@t('admin.people')</div>
      </a>
      <ul>
        @if ($can('staff.view'))
          <li><a href="{{ route('admin.staff.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.staff')</a></li>
        @endif
        @if ($can('designations.view'))
          <li><a href="{{ route('admin.designations.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.designations')</a></li>
        @endif
        @if ($can('students.view'))
          <li><a href="{{ route('admin.students.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.students')</a></li>
        @endif
        @if ($can('guardians.view'))
          <li><a href="{{ route('admin.guardians.index') }}"><i class="bi bi-arrow-right-short"></i>@t('admin.guardians')</a></li>
        @endif
      </ul>
    </li>

  </ul>
  <!--end navigation-->
</aside>
