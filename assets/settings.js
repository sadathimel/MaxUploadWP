jQuery(document).ready(function ($) {
  // Tab switching
  $(".wpbu-tab").on("click", function () {
    var tab = $(this).data("tab");
    $(".wpbu-tab").removeClass("active");
    $(".wpbu-tab-content").hide();
    $(this).addClass("active");
    $("#" + tab + "-tab").show();
  });

  // Memory limit warning
  $("#wpbu_memory_limit")
    .on("change", function () {
      var value = parseFloat($(this).val()) / 1024; // Convert MB to GB
      var warning = $("#wpbu_memory_warning");
      if (value > 4) {
        warning.show();
      } else {
        warning.hide();
      }
    })
    .trigger("change");
});
