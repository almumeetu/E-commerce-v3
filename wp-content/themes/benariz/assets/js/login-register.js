function moveToNext(currentInput, nextInputName) {
  if (currentInput.value.length === 1) {
      document.getElementsByName(nextInputName)[0].focus();
  }
}

function validateAndSubmit() {
  const inputs = document.querySelectorAll('.verification-inputs input');
  const allFilled = Array.from(inputs).every(input => input.value.length === 1);
}

document.addEventListener('DOMContentLoaded', function() {

  // eye icon on login form
  const passwordField = document.getElementById('password');
  const togglePassword = document.getElementById('togglePassword');

  if (togglePassword) {
    if (!togglePassword.hasAttribute('data-listener')) {
      togglePassword.addEventListener('click', function() {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);

        this.classList.toggle('ri-eye-off-fill');
        this.classList.toggle('ri-eye-fill');
      });
      togglePassword.setAttribute('data-listener', 'true');
    }
  }

  // Eye icon visibility on register form
  const registerPasswordField = document.getElementById('user_password');
  const registerTogglePassword = document.getElementById('togglePasswordRegister');

  if(registerTogglePassword){
    if (!registerTogglePassword.hasAttribute('data-listener')) {
      registerTogglePassword.addEventListener('click', function() {
        const type = registerPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
        registerPasswordField.setAttribute('type', type);
  
        this.classList.toggle('ri-eye-off-fill');
        this.classList.toggle('ri-eye-fill');
      });
      registerTogglePassword.setAttribute('data-listener', 'true');
    }
    
  }

  /** Reset password form eye icon visibility */
  // New passowrd
  const newPasswordField = document.getElementById('new_password');
  const toggleNewPassword = document.getElementById('toggleNewPassword');

  if (toggleNewPassword) {
    if (!toggleNewPassword.hasAttribute('data-listener')) {
      toggleNewPassword.addEventListener('click', function() {
        const type = newPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
        newPasswordField.setAttribute('type', type);

        this.classList.toggle('ri-eye-off-fill');
        this.classList.toggle('ri-eye-fill');
      });
      toggleNewPassword.setAttribute('data-listener', 'true');
    }
    
  }
  // Confirm password
  const confirmPasswordField = document.getElementById('confirm_password');
  const confirmTogglePassword = document.getElementById('toggleConfirmPassword');

  if (confirmTogglePassword) {
    if (!confirmTogglePassword.hasAttribute('data-listener')) {
      confirmTogglePassword.addEventListener('click', function() {
        const type = confirmPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPasswordField.setAttribute('type', type);
  
        this.classList.toggle('ri-eye-off-fill');
        this.classList.toggle('ri-eye-fill');
      });
      confirmTogglePassword.setAttribute('data-listener', 'true');
    }
    
  }

  /** Different types form visibility on click */
  // Login, registration & verification
  const loginBtn = document.getElementById('loginBtn');
  if (loginBtn) {
    loginBtn.addEventListener('click', function() {
      document.getElementById('loginForm').style.display = 'block';
      document.getElementById('registerForm').style.display = 'none';
      document.getElementById('resetPasswordForm').style.display = 'none';
      document.getElementById('resetMessage').style.display = 'none';
      document.getElementById('loginBtn').classList.add('active');
      document.getElementById('registerBtn').classList.remove('active');
      document.getElementById('loginBtn').style.paddingRight = '30px';
    });
  }
  
  const registerBtn = document.getElementById('registerBtn');
  if(registerBtn) {
    registerBtn.addEventListener('click', function() {
      document.getElementById('loginForm').style.display = 'none';
      document.getElementById('registerForm').style.display = 'block';
      document.getElementById('resetPasswordForm').style.display = 'none';
      document.getElementById('resetMessage').style.display = 'none';
      document.getElementById('registerBtn').classList.add('active');
      document.getElementById('loginBtn').classList.remove('active');
      document.getElementById('registerBtn').style.paddingLeft = '30px';
    });
  }

  const resetPasswordBtn = document.getElementById('resetPasswordBtn');
  if(resetPasswordBtn) {
    resetPasswordBtn.addEventListener('click', function(e) {
      e.preventDefault();
      document.getElementById('loginForm').style.display = 'none';
      document.getElementById('registerForm').style.display = 'none';
      document.getElementById('resetPasswordForm').style.display = 'block';
      document.getElementById('resetMessage').style.display = 'none';
      document.getElementById('loginBtn').classList.remove('active');
    });
  }

  //** Request new reset link */ 
  // Get the current URL query string
  const urlParams = new URLSearchParams(window.location.search);
  const formToShow = urlParams.get('show');

  // Elements for the forms
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const resetPasswordForm = document.getElementById('resetPasswordForm');

  // Initially hide all forms
  if(loginForm) {
    loginForm.style.display = 'none';
  }
  if(registerForm) {
    registerForm.style.display = 'none';
  }
  if(resetPasswordForm) {
    resetPasswordForm.style.display = 'none';
  }

  // Show the appropriate form based on query string
  if (formToShow === 'resetpassword') {
    if(resetPasswordForm) {
      resetPasswordForm.style.display = 'block';
    }
      document.getElementById('loginBtn').classList.remove('active');
  } else if (formToShow === 'register') {
    if(registerForm) {
      registerForm.style.display = 'block';
    }
  } else {
    if(loginForm) {
      loginForm.style.display = 'block'; 
    }
  }

  /** Handle form visibility based on the reset status */
  var resetForm = document.getElementById('loginForm');
  var resetMessage = document.getElementById('resetMessage');
  if (resetForm) {
  var resetStatus = resetForm.getAttribute('data-status');
  }
  if (resetStatus === 'success' || resetStatus === 'error') {
      resetForm.style.display = 'none';
      resetMessage.style.display = 'block';
      resetPasswordForm.style.display = 'block';
  }
});



// Request new link JS
jQuery(document).ready(function($) {
  $(document).off('click', '#request__new-reset-link').on('click', '#request__new-reset-link', function() {
      // Retrieve the email from the current page URL
      const urlParams = new URLSearchParams(window.location.search);
      const email = urlParams.get('email');

      if (!email) {
          alert("Email parameter is missing in the URL.");
          return;
      }
    $.ajax({
        url: resetAjax.ajaxurl,
        type: 'POST',
        data: {
            action: 'benariz_custom_password_reset_request',
            nonce: resetAjax.nonce,
            reset_email: email
        },
        success: function(response) {
          const messageContainer = document.querySelector('.reset__error-message');
      
          if (response.success) {
              messageContainer.innerHTML = 'Password reset link has been sent to your email.';
              messageContainer.style.color = 'green';  
          } else {
              messageContainer.innerHTML = 'Error: ' + response.data;
              messageContainer.style.color = 'red'; 
          }
      
          document.querySelector('.error__message').style.display = 'block';
      },
        error: function() {
            alert('An error occurred. Please try again.');
        }
    });
  });
});
  

