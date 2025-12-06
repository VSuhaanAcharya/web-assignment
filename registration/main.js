$(function(){
  $('#regForm').on('submit', function(e){
    var name = $('#fullname').val().trim();
    var email = $('#email').val().trim();
    var phone = $('#phone').val().trim();
    var agree = $('#agree').prop('checked');

    if(!name || !email || !phone){
      e.preventDefault();
      $('#message').removeClass('hidden').text("Fill all required fields.");
      return false;
    }
    if(!agree){
      e.preventDefault();
      $('#message').removeClass('hidden').text("Agree to continue.");
      return false;
    }
  });
});
