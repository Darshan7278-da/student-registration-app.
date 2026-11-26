$(document).ready(function () {
  $('#registrationForm').on('submit', function (event) {
    const phone = $('#phone').val().trim();

    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      alert('Please enter a valid 10-digit phone number.');
      $('#phone').focus();
      return;
    }
  });

  // Prevent selecting a future date as date of birth.
  const today = new Date();
  const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
    .toISOString()
    .split('T')[0];

  $('#dob').attr('max', localDate);
});
