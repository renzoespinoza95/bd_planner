<?php include $path_public . "/admin/header.php"; ?>
<body>
<?php
boot::select2();
boot::vuejs2();
boot::datatables();
boot::apprise();
boot::scal();
?>
<!-- Recomendado: incluye Moment.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.bundle.min.js"></script>

  <!-- fin sidebar -->
  <div class="navbar navbar-fixed-top">
    <div class="navbar-inner">
<?php include $path_public . "/admin/menu.php"; ?>
    </div>
  </div>
  <div class="container">
  <?php 
  include "vista.php"; 
  include $path_public . "/admin/footer.php"; 
  ?>
  </div>
</body>
</html>
