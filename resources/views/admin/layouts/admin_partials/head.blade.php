<!doctype html>
<html lang="{{ app()->getLocale() }}" class="minimal-theme" data-locale="{{ app()->getLocale() }}">

<head>
  {{-- Required meta tags --}}
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" href="{{ asset('assets/backend') }}/assets/images/favicon-32x32.png" type="image/png" />

  {{-- plugins (kept from provided head.blade.php) --}}
  <link href="{{ asset('assets/backend') }}/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css"
    rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">

  {{-- Local theme stylesheets (graceful fallback if not present) --}}
  <link href="{{ asset('assets/backend') }}/assets/css/bootstrap-extended.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/css/style.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/css/icons.css" rel="stylesheet">
  <link href="{{ asset('assets/backend') }}/assets/css/pace.min.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/css/dark-theme.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/css/light-theme.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/css/semi-dark.css" rel="stylesheet" />
  <link href="{{ asset('assets/backend') }}/assets/css/header-colors.css" rel="stylesheet" />

  {{-- 3rd-party UI helpers --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">

  <title>@yield('pageTitle', __('admin.app_name'))</title>

  @stack('styles')

  {{-- Bootstrap pagination polish --}}
  <style>
    .pagination .page-item .page-link {
      color: #0d6efd;
    }

    .pagination .page-item.active .page-link {
      background-color: #0d6efd;
      border-color: #0d6efd;
      color: #fff;
    }

    .pagination {
      margin-bottom: 0;
    }

    [data-i18n] {
      transition: opacity 0.15s ease-in-out;
    }
  </style>

  @livewireStyles
  {{-- Flasher CSS is rendered with the rest in the master layout. --}}
</head>
