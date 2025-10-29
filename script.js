$(document).ready(function(){
  $("#registrationForm").on("submit", function(e){
    e.preventDefault(); // prevent normal submission

    $.ajax({
      url: "submit.php",
      type: "POST",
      data: $(this).serialize(),
      success: function(response){
        $("#result").html(response).fadeIn();
        $("#registrationForm")[0].reset();
      },
      error: function(){
        $("#result").html("<p style='color:red;'>Error submitting the form!</p>").fadeIn();
      }
    });
  });

  // Clear the result box when Reset is clicked
  $("#resetBtn").on("click", function(){
    $("#result").fadeOut(200, function(){ $(this).html(""); });
  });
});
