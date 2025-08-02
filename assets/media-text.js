jQuery(document).ready(function ($) {
  // Check if wpbu_settings is defined
  if (typeof wpbu_settings === "undefined") {
    return;
  }

  // Function to update upload size text
  function updateUploadSizeText() {
    var uploadNotice = $("p.max-upload-size");
    if (uploadNotice.length) {
      uploadNotice.html(
        "Maximum upload file size: " +
          wpbu_settings.max_size +
          " GB. Changed by " +
          '<a href="' +
          wpbu_settings.settings_url +
          '" style="margin-left: 5px;">MaxUpload WP</a>'
      );
      return true;
    }
    return false;
  }

  // Try updating text immediately
  updateUploadSizeText();

  // Retry for 30 seconds (300 * 100ms)
  var maxAttempts = 300;
  var attempts = 0;
  var checkExist = setInterval(function () {
    attempts++;
    if (updateUploadSizeText()) {
      clearInterval(checkExist);
    }
    if (attempts >= maxAttempts) {
      clearInterval(checkExist);
    }
  }, 100);

  // Fallback: Run after DOM is fully loaded
  $(window).on("load", function () {
    updateUploadSizeText();
  });

  // Fallback: Run on any AJAX complete event
  $(document).ajaxComplete(function () {
    updateUploadSizeText();
  });
});
