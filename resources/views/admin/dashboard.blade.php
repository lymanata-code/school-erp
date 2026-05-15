@extends('admin.layouts.admin_layout')

@section('pageTitle', __('admin.dashboard'))
@section('breadcrumbTitle', __('admin.dashboard'))

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">@t('admin.dashboard')</li>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted small">@t('admin.companies')</p>
                            <h3 class="mb-0">{{ $totalCompanies }}</h3>
                        </div>
                        <div class="ms-auto fs-2 text-primary"><i class="bi bi-building"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted small">@t('admin.branches')</p>
                            <h3 class="mb-0">{{ $totalBranches }}</h3>
                        </div>
                        <div class="ms-auto fs-2 text-success"><i class="bi bi-shop"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted small">@t('admin.students')</p>
                            <h3 class="mb-0">{{ $totalStudents }}</h3>
                        </div>
                        <div class="ms-auto fs-2 text-info"><i class="bi bi-mortarboard"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted small">@t('admin.staff')</p>
                            <h3 class="mb-0">{{ $totalStaff }}</h3>
                        </div>
                        <div class="ms-auto fs-2 text-warning"><i class="bi bi-person-vcard"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5>@t('admin.dashboard')</h5>
            <p class="text-muted">Welcome to @lang('admin.app_name'). Use the sidebar to manage organisation, academics, people, and access control.</p>
        </div>
    </div>
@endsection
