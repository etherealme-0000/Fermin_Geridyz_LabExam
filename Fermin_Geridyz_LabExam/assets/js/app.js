// Show / hide password
document.querySelectorAll('[data-toggle]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = document.getElementById(btn.dataset.toggle);
    input.type = input.type === 'password' ? 'text' : 'password';
  });
});

// Client-side validation (PHP re-validates on the server)
var form = document.querySelector('form[data-validate]');
if (form) {
  var isRegister = form.dataset.validate === 'register';
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function setMsg(input, text) {
    var holder = input.closest('.pw') || input;
    holder.nextElementSibling.textContent = text;
    input.classList.toggle('invalid', !!text);
    return !text;
  }

  form.addEventListener('submit', function (e) {
    var ok = true;
    var f = form.elements;

    if (isRegister) {
      ok = setMsg(f.name, f.name.value.trim() ? '' : 'Full name is required.') && ok;
    }
    var em = f.email.value.trim();
    ok = setMsg(f.email, !em ? 'Email is required.' : (!emailRe.test(em) ? 'Enter a valid email address.' : '')) && ok;

    var pw = f.password.value, pwMsg = '';
    if (!pw) pwMsg = 'Password is required.';
    else if (isRegister && pw.length < 8) pwMsg = 'Use at least 8 characters.';
    else if (isRegister && !(/[A-Za-z]/.test(pw) && /\d/.test(pw))) pwMsg = 'Include at least one letter and one number.';
    ok = setMsg(f.password, pwMsg) && ok;

    if (isRegister) {
      var cf = f.confirm.value;
      ok = setMsg(f.confirm, !cf ? 'Please confirm your password.' : (cf !== pw ? 'Passwords do not match.' : '')) && ok;
    }
    if (!ok) e.preventDefault();
  });
}