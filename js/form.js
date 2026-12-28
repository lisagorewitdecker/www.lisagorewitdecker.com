$(function() {
  function after_form_submitted(data) {
    if (data && data.result === "success") {
      $("form#reused_form").hide();
      $("#error_message").hide();
      $("#success_message").show().trigger("focus");
      return;
    }

    var $errorMessage = $("#error_message");
    var $errorList = $errorMessage.find("ul");
    var errors = data && data.errors && typeof data.errors === "object" ? data.errors : {};

    if (!$errorList.length) {
      $errorList = $("<ul></ul>").appendTo($errorMessage);
    }
    $errorList.empty();

    $.each(errors, function(key, value) {
      $("<li></li>")
        .text(key + ": " + value)
        .appendTo($errorList);
    });

    $("#success_message").hide();
    $errorMessage.show().trigger("focus");
  }

  $("#reused_form").on("submit", function(event) {
    event.preventDefault();

    var $form = $(this);
    var $submitButton = $form.find('button[type="submit"]');
    $submitButton.each(function() {
      var $button = $(this);
      $button.data("original-label", $button.text());
      $button.prop("disabled", true).text("Sending ...");
    });

    $.ajax({
      type: "POST",
      url: "handler.php",
      data: $form.serialize(),
      dataType: "json",
      success: after_form_submitted,
      error: function() {
        $("#success_message").hide();
        $("#error_message ul").remove();
        $("#error_message").show().trigger("focus");
      },
      complete: function() {
        $submitButton.each(function() {
          var $button = $(this);
          var originalLabel = $button.data("original-label");
          if (originalLabel) {
            $button.text(originalLabel).removeData("original-label");
          }
          $button.prop("disabled", false);
        });
      }
    });
  });
});
