{{-- resources/views/templates/footer.blade.php --}}
<footer class="footer px-4">
  <div>
    <a href="https://coreui.io">Wiloco</a> © {{ date('Y') }} creativeLabs.
  </div>
  <div class="ms-auto">
    Powered by&nbsp;<a href="https://coreui.io/bootstrap/docs/">Wiloco UI Components</a>
  </div>
</footer>

<script src="{{ asset('vendors/@coreui/coreui/js/coreui.bundle.min.js') }}"></script>
<script src="{{ asset('vendors/simplebar/js/simplebar.min.js') }}"></script>

<script>
  const header = document.querySelector('header.header');
  document.addEventListener('scroll', () => {
    if (header) {
      header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
    }
  });
</script>

<script src="{{ asset('vendors/chart.js/js/chart.umd.js') }}"></script>
<script src="{{ asset('vendors/@coreui/chartjs/js/coreui-chartjs.js') }}"></script>
<script src="{{ asset('vendors/@coreui/utils/js/index.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>

@stack('scripts')