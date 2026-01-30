<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
  <meta charset="utf-8" />
  <title>Dashboard </title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
  <meta content="Myra Studio" name="author" />

  @include('admin.include.style')
</head>

<body>

  <!-- Begin page -->
  <div class="layout-wrapper">

    <!-- ========== Left Sidebar ========== -->
    @include('admin.include.sidebar')



    <!-- ============================================================== -->
    <!-- Start Page Content here -->
    <!-- ============================================================== -->

    <div class="page-content">

      <!-- ========== Topbar Start ========== -->
      @include('admin.include.header')
      <!-- ========== Topbar End ========== -->

      @yield('admin_content')
      <!-- content -->

      <!-- Footer Start -->
      @include('admin.include.footer')
      <!-- end Footer -->

    </div>

    <!-- ============================================================== -->
    <!-- End Page content -->
    <!-- ============================================================== -->

  </div>
  <!-- END wrapper -->



  @include('admin.include.script')
  @stack('admin_script')


</body>

</html>