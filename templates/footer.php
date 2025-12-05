  </main>

  <footer class="bg-dark text-light py-3 mt-auto">
    <div class="container text-center small">
      &copy; <?= date('Y'); ?> Junior Web Developer 
    </div>
  </footer>

  <!-- Bootstrap & jQuery -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>

  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

  <!-- DataTables -->
  <script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.0.3/js/dataTables.bootstrap5.js"></script>

  <script>
    $(document).ready(function () {
      if ($('#table').length) {
        new DataTable('#table', {
          autoWidth: false,
          paging: true,
          searching: true,
          info: true
        });
      }
    });
  </script>
</body>
</html>
