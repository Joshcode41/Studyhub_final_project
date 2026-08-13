/* ============================================================
   STUDENT STUDY HUB — SCRIPT.JS
   External JavaScript for interactivity across all pages.
   Every feature below checks that its target elements exist
   before running, so this one file can be safely linked from
   index.html, resources.html, gallery.html and register.html.
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {
  initWelcomeMessage();
  initTipGenerator();
  initRegisterForm();
  initGalleryFavorites();
  initSubjectFilters();
});

/* ============================================================
   1. WELCOME MESSAGE (Home page)
   Prompts the visitor for their name once, remembers it in
   localStorage, and greets them personally every time after.
   ============================================================ */
function initWelcomeMessage() {
  var welcomeEl = document.getElementById('welcomeMsg');
  if (!welcomeEl) return; // only runs on index.html

  var STORAGE_KEY = 'studyHubStudentName';
  var name = localStorage.getItem(STORAGE_KEY);

  if (!name) {
    var input = window.prompt('Welcome to Student Study Hub! What should we call you?');
    if (input && input.trim().length > 0) {
      name = input.trim();
      localStorage.setItem(STORAGE_KEY, name);
    }
  }

  if (name) {
    welcomeEl.textContent = 'Welcome back, ' + name + '! Ready to make today count?';
  } else {
    welcomeEl.textContent = 'Welcome, guest! Feel free to explore at your own pace.';
  }
}

/* ============================================================
   2. DYNAMIC CONTENT — Random Study Tip generator (Home page)
   Clicking the button swaps in a new tip each time.
   ============================================================ */
function initTipGenerator() {
  var tipBtn = document.getElementById('tipBtn');
  var tipOutput = document.getElementById('tipOutput');
  if (!tipBtn || !tipOutput) return; // only runs on index.html

  var tips = [
    'Try the Pomodoro technique: 25 minutes of focused study, then a 5 minute break.',
    'Teach a concept out loud to a friend — if you can explain it, you know it.',
    'Write down 3 goals before every study session so you know when to stop.',
    'Keep your phone in another room while you study to protect your focus.',
    'Review yesterday\'s notes for 5 minutes before starting new material.',
    'Study your hardest subject first, while your energy is highest.',
    'Use past papers under timed conditions to build real exam stamina.',
    'Turn key facts into flashcards — short, frequent reviews beat one long cram.',
    'Sleep is part of studying: your brain files away memories while you rest.',
    'Change locations occasionally; a fresh environment can sharpen focus.'
  ];

  var lastIndex = -1;

  tipBtn.addEventListener('click', function () {
    var index;
    do {
      index = Math.floor(Math.random() * tips.length);
    } while (index === lastIndex && tips.length > 1);
    lastIndex = index;

    tipOutput.style.opacity = 0;
    window.setTimeout(function () {
      tipOutput.textContent = tips[index];
      tipOutput.style.opacity = 1;
    }, 120);
  });
}

/* ============================================================
   3. FORM VALIDATION (Register page)
   Confirms every required field is filled in before allowing
   "submission", showing inline errors plus a summary banner.
   ============================================================ */
function initRegisterForm() {
  var form = document.getElementById('registerForm');
  if (!form) return; // only runs on register.html

  var alertBox = document.getElementById('formAlert');
  var charCounter = document.getElementById('charCounter');
  var reasonField = document.getElementById('reason');

  // Live character counter for the "reason" textarea (bonus dynamic content)
  if (reasonField && charCounter) {
    var maxLen = parseInt(reasonField.getAttribute('maxlength'), 10) || 500;
    reasonField.addEventListener('input', function () {
      var used = reasonField.value.length;
      charCounter.textContent = used + ' / ' + maxLen + ' characters';
      charCounter.classList.toggle('limit-near', used > maxLen * 0.9);
    });
  }

  // Fields that must simply be non-empty
  var requiredTextFields = [
    { id: 'firstname', label: 'First name' },
    { id: 'lastname', label: 'Last name' },
    { id: 'dob', label: 'Date of birth' },
    { id: 'email', label: 'Email address' },
    { id: 'phone', label: 'Phone number' },
    { id: 'address', label: 'Home address' },
    { id: 'studentid', label: 'Student ID' },
    { id: 'username', label: 'Username' },
    { id: 'password', label: 'Password' }
  ];

  function setFieldState(inputEl, isValid, message) {
    var fieldWrap = inputEl.closest('.field');
    if (!fieldWrap) return;

    var errorEl = fieldWrap.querySelector('.field-error');
    if (!errorEl) {
      errorEl = document.createElement('span');
      errorEl.className = 'field-error';
      fieldWrap.appendChild(errorEl);
    }

    if (isValid) {
      fieldWrap.classList.remove('invalid');
    } else {
      fieldWrap.classList.add('invalid');
      errorEl.textContent = message;
    }
  }

  function showAlert(type, message) {
    alertBox.textContent = message;
    alertBox.className = 'form-alert show ' + type;
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();

    var firstInvalidEl = null;
    var allValid = true;

    // Check plain required text/email/date/password inputs
    requiredTextFields.forEach(function (field) {
      var inputEl = document.getElementById(field.id);
      if (!inputEl) return;
      var value = inputEl.value.trim();
      var isValid = value.length > 0;

      if (isValid && field.id === 'email') {
        // simple email shape check
        isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
        if (!isValid) {
          setFieldState(inputEl, false, 'Please enter a valid email address.');
          allValid = false;
          if (!firstInvalidEl) firstInvalidEl = inputEl;
          return;
        }
      }

      setFieldState(inputEl, isValid, field.label + ' is required.');
      if (!isValid) {
        allValid = false;
        if (!firstInvalidEl) firstInvalidEl = inputEl;
      }
    });

    // Check the gender radio group
    var genderChecked = form.querySelector('input[name="gender"]:checked');
    var genderGroup = document.querySelector('.radio-row');
    if (genderGroup) {
      var genderFieldWrap = genderGroup.closest('.field');
      var genderError = genderFieldWrap ? genderFieldWrap.querySelector('.field-error') : null;
      if (!genderError && genderFieldWrap) {
        genderError = document.createElement('span');
        genderError.className = 'field-error';
        genderFieldWrap.appendChild(genderError);
      }
      if (!genderChecked) {
        allValid = false;
        if (genderFieldWrap) genderFieldWrap.classList.add('invalid');
        if (genderError) genderError.textContent = 'Please select a gender.';
        if (!firstInvalidEl) firstInvalidEl = genderGroup.querySelector('input');
      } else if (genderFieldWrap) {
        genderFieldWrap.classList.remove('invalid');
      }
    }

    if (!allValid) {
      showAlert('error', 'Please fill in all required fields highlighted below before submitting.');
      if (firstInvalidEl) firstInvalidEl.focus();
      return;
    }

    // All good client-side — let the browser submit the form for real,
    // over POST, to register.php (which re-validates, saves to MySQL via
    // MySQLi, and shows the received data + retrieved records).
    showAlert('success', 'Looks good! Sending your details to the server...');
    form.submit();
  });
}

/* ============================================================
   4. DYNAMIC CONTENT — Gallery favorites (Gallery page)
   Clicking the heart on a photo toggles it as a favorite and
   keeps a live running total.
   ============================================================ */
function initGalleryFavorites() {
  var favButtons = document.querySelectorAll('.fav-btn');
  var counterEl = document.getElementById('favCount');
  if (favButtons.length === 0) return; // only runs on gallery.html

  favButtons.forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();

      var isActive = btn.classList.toggle('active');
      btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      btn.setAttribute('aria-label', isActive ? 'Remove from favorites' : 'Add to favorites');
      updateFavCount();
    });
  });

  function updateFavCount() {
    if (!counterEl) return;
    var total = document.querySelectorAll('.fav-btn.active').length;
    counterEl.textContent = total;
  }
}

/* ============================================================
   5. DYNAMIC CONTENT — Subject filter (Resources page)
   Filters the subjects table by clicking a pill button, and
   shows/hides matching rows.
   ============================================================ */
function initSubjectFilters() {
  var filterButtons = document.querySelectorAll('.filter-btn');
  if (filterButtons.length === 0) return; // only runs on resources.html

  var rows = document.querySelectorAll('table tr[data-subject]');

  filterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterButtons.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      var filter = btn.getAttribute('data-filter');
      rows.forEach(function (row) {
        var matches = filter === 'all' || row.getAttribute('data-subject') === filter;
        row.classList.toggle('row-hidden', !matches);
      });
    });
  });
}
