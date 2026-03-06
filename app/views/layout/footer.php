</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Evita que la navegación interna abra nuevas pestañas
  document.addEventListener('DOMContentLoaded', function () {
    // Enlaces
    document.querySelectorAll('a[target]').forEach(function (a) {
      a.removeAttribute('target');
    });

    // Formularios
    document.querySelectorAll('form[target]').forEach(function (f) {
      f.removeAttribute('target');
    });
  });
</script>
</body>
</html>
