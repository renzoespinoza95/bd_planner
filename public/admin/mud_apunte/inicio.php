<?php include $path_public . "/admin/header.php"; ?>
<body>
<?php
boot::vuejs2();
boot::vue_select();
boot::datatables();
boot::summernote();   
boot::apprise();
?>
  <!-- fin sidebar -->
  <div class="navbar navbar-fixed-top">
    <div class="navbar-inner">
<?php include $path_public . "/admin/menu.php"; ?>
    </div>
  </div>
  <div class="container">
    <div class="row-fluid">
      <?php
      include "lista.php";   
      ?>
    </div>
    <?php   
    include $path_public . "/admin/footer.php"; 
    ?>
  </div>  
</body>
</html>
