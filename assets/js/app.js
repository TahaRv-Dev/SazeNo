$(document).ready(function () {
  $("#mobileMenuBtn").click(function () {
    $("#mobileMenu").slideToggle();
  });
});

$(".faq-btn").click(function () {
  $(this).next(".faq-content").slideToggle();
});

$("#consultationForm").submit(function (e) {
  e.preventDefault();

  $.ajax({
    url: "ajax/save-consultation.php",

    method: "POST",

    data: $(this).serialize(),

    success: function (response) {
      if (response.status) {
        $("#consultationResult").html(
          '<div class="text-green-600">درخواست شما ثبت شد.</div>',
        );

        $("#consultationForm")[0].reset();
      } else {
        $("#consultationResult").html(
          '<div class="text-red-600">' + response.message + "</div>",
        );
      }
    },
  });
});
