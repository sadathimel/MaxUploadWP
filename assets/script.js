jQuery(document).ready(function ($) {
  // Check if wpbu_ajax is defined
  if (typeof wpbu_ajax === "undefined") {
    return;
  }

  // Check if Resumable is defined
  if (typeof Resumable === "undefined") {
    return;
  }

  // Wait for DOM elements to be available
  var maxAttempts = 100; // Try for 10 seconds (100 * 100ms)
  var attempts = 0;
  var checkElements = setInterval(function () {
    attempts++;
    var dropzone = $(".wpbu-dropzone")[0];
    var browseButton = $(".wpbu-browse")[0];

    if (dropzone && browseButton) {
      // Initialize Resumable.js
      var r = new Resumable({
        target: wpbu_ajax.ajax_url,
        query: { action: "wpbu_upload", nonce: wpbu_ajax.nonce },
        chunkSize: 1 * 1024 * 1024, // 1MB chunks
        simultaneousUploads: 3,
        testChunks: true,
        throttleProgressCallbacks: 1,
      });

      // Assign drop target
      r.assignDrop(dropzone);

      // Assign browse button
      r.assignBrowse(browseButton);

      // Handle file add
      r.on("fileAdded", function (file) {
        $(".wpbu-dropzone")
          .addClass("border-success")
          .removeClass("border-danger");
        $(".wpbu-progress").addClass("show");
        r.upload();
      });

      // Handle progress
      r.on("fileProgress", function (file) {
        var progress = Math.floor(file.progress() * 100);
        $(".wpbu-progress-bar")
          .css("width", progress + "%")
          .text(progress + "%");
      });

      // Handle success
      r.on("fileSuccess", function (file, message) {
        $(".wpbu-dropzone").text("Upload complete: " + file.fileName);
        $(".wpbu-progress").removeClass("show");
      });

      // Handle error
      r.on("fileError", function (file, message) {
        $(".wpbu-dropzone")
          .addClass("border-danger")
          .removeClass("border-success")
          .text("Upload failed: " + message);
        $(".wpbu-progress").removeClass("show");
      });

      clearInterval(checkElements);
    }
    if (attempts >= maxAttempts) {
      clearInterval(checkElements);
    }
  }, 100);

  // Handle shortcode button click
  $("#wpbu-insert-shortcode").on("click", function (e) {
    e.preventDefault();
    var shortcode =
      '[wp_big_upload max_size="15360" allowed_types="pdf,zip,mp4"]';
    if (typeof wp.blocks !== "undefined") {
      // Gutenberg editor
      wp.data
        .dispatch("core/block-editor")
        .insertBlocks(
          wp.blocks.createBlock("core/shortcode", { text: shortcode })
        );
    } else {
      // Classic editor
      window.send_to_editor(shortcode);
    }
  });

  // Handle media upload button click
  $("#wpbu-media-upload").on("click", function (e) {
    e.preventDefault();
    $(".wpbu-dropzone").toggle();
  });
});

function updateMemoryWarning(select) {
  var warning = document.getElementById("memory-warning");
  var selectedValue = parseInt(select.value, 10);

  if (!warning || isNaN(selectedValue)) return;

  if (selectedValue > 4096) {
    warning.style.display = "block";
  } else {
    warning.style.display = "none";
  }
}

document.addEventListener("DOMContentLoaded", function () {
  var select = document.getElementById("wpbu_memory_limit");
  if (select) {
    updateMemoryWarning(select);
  }
});
