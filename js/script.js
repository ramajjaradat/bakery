// JavaScript and jQuery code for the whole site
$(function () {

  // 1. Ask before deleting or removing anything
  $("form[data-confirm]").on("submit", function (event) {
    if (!confirm($(this).data("confirm"))) {
      event.preventDefault();
    }
  });

  // 2. Live search on the products page (filters while typing)
  $("#live-search").on("input", function () {
    var text = $(this).val().toLowerCase().trim();

    $(".product-item").each(function () {
      var name = $(this).data("name").toString().toLowerCase();
      $(this).toggle(name.indexOf(text) !== -1);
    });

    // Hide a category if none of its products match
    $(".category").each(function () {
      var matches = $(this).find(".product-item").filter(function () {
        return this.style.display !== "none";
      });
      $(this).toggle(matches.length > 0);
    });

    $("#no-results").toggleClass("d-none", $(".category:visible").length > 0);
  });

  // 3. Register page: the two passwords must be the same
  $("#password, #confirm-password").on("input", function () {
    var confirmBox = document.getElementById("confirm-password");
    if (confirmBox) {
      var same = confirmBox.value === $("#password").val();
      confirmBox.setCustomValidity(same ? "" : "The passwords do not match.");
    }
  });

  // 4. Cart page: update the subtotals and total while changing quantities
  $(".cart-quantity").on("input", function () {
    var total = 0;
    $(".cart-quantity").each(function () {
      var subtotal = Number($(this).data("price")) * (Number($(this).val()) || 0);
      $(this).closest("tr").find(".subtotal").text(subtotal.toFixed(2) + " JOD");
      total += subtotal;
    });
    $("#cart-total").text(total.toFixed(2) + " JOD");
  });

  // 5. Count the characters of long text boxes
  $("textarea[maxlength]").each(function () {
    var box = $(this);
    var counter = $('<div class="form-text mb-3"></div>').insertAfter(box);
    function update() {
      counter.text(box.val().length + " / " + box.attr("maxlength"));
    }
    box.on("input", update);
    update();
  });

  // 6. Hide success messages after 4 seconds
  setTimeout(function () {
    $(".alert-success").fadeOut();
  }, 4000);
});
