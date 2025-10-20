
<?php

if (isset($_SESSION['alert']) && isset($_SESSION['text'])) {
    $alert = $_SESSION['alert'];
    $text = $_SESSION['text'];

    // Display toastr notifications based on the session values
    echo '<script>
      window.addEventListener("DOMContentLoaded", function () {
        toastr.options = {
          closeButton: true,
          debug: false,
          newestOnTop: false,
          progressBar: false,
          positionClass: "toast-top-right",
          preventDuplicates: false,
          onclick: null,
          showDuration: "3000",
          hideDuration: "1000",
          timeOut: "5000",
          extendedTimeOut: "1000",
          showEasing: "swing",
          hideEasing: "linear",
          showMethod: "fadeIn",
          hideMethod: "fadeOut",
        };
        
        var alertType = "' . $alert . '";
        var message = "' . $text . '";
        
        if (alertType === "info") {
          toastr.info(message, "Info messages");
        } else if (alertType === "success") {
          toastr.success(message, "Success messages");
        } else if (alertType === "warning") {
          toastr.warning(message, "Warning messages");
        } else if (alertType === "danger") {
          toastr.error(message, "Danger messages");
        }
      });
    </script>';
    
    unset($_SESSION['alert']);
    unset($_SESSION['text']);
}
?>
