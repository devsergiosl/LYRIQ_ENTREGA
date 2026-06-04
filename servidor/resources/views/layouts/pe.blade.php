</body>
  <script>
    function togglePricing() {
        const isAnnual = document.getElementById('toggleAnnual').checked;
        document.querySelectorAll('.price-monthly').forEach(el => el.classList.toggle('d-none', isAnnual));
        document.querySelectorAll('.price-annual').forEach(el => el.classList.toggle('d-none', !isAnnual));
        document.querySelectorAll('.duration').forEach(el => el.textContent = isAnnual ? '{{ __('idioma.año') }}' : '{{ __('idioma.mes') }}');
    }
  </script>
  
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
  
  @yield('scripts')
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</html>
