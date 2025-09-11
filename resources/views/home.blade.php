
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Student Enrollment Form</title>

  <!-- Basic styling (modern, clean) -->
  <style>
    :root{
      --bg: #f6f8fb;
      --card: #ffffff;
      --accent: #2563eb;
      --muted: #6b7280;
      --success: #059669;
      --danger: #dc2626;
      --radius: 12px;
      --gap: 16px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    html,body{height:100%;}
    body{
      margin:0;
      background: linear-gradient(180deg, #eef2ff 0%, var(--bg) 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
      color:#111827;
    }

    .container{
      width:100%;
      max-width:980px;
      background:var(--card);
      border-radius:var(--radius);
      box-shadow: 0 8px 30px rgba(16,24,40,0.08);
      padding:28px;
      box-sizing:border-box;
    }

    h1{
      margin:0 0 6px 0;
      font-size:20px;
      letter-spacing: -0.2px;
    }
    p.lead{
      margin:0 0 18px 0;
      color:var(--muted);
      font-size:14px;
    }

    form{
      display:grid;
      gap:var(--gap);
    }

    .grid{
      display:grid;
      gap:12px;
    }

    /* responsive columns */
    .two { grid-template-columns: 1fr 1fr; }
    .three { grid-template-columns: repeat(3, 1fr); }
    .four { grid-template-columns: repeat(4, 1fr); }

    @media (max-width:880px){
      .two, .three, .four { grid-template-columns: 1fr; }
    }

    label{
      display:block;
      font-size:13px;
      color:#374151;
      margin-bottom:6px;
    }

    .field{
      display:flex;
      flex-direction:column;
    }

    input[type="text"], input[type="email"], input[type="date"], input[type="tel"], select, textarea {
      border:1px solid #e6e9ef;
      background:#fff;
      padding:10px 12px;
      border-radius:10px;
      font-size:14px;
      outline:none;
      transition: box-shadow .12s, border-color .12s;
    }

    input:focus, select:focus, textarea:focus {
      border-color: rgba(37,99,235,0.9);
      box-shadow: 0 4px 18px rgba(37,99,235,0.08);
    }

    .small{
      font-size:12px;
      color:var(--muted);
      margin-top:6px;
    }

    .row-center{
      display:flex;
      gap:12px;
      align-items:center;
    }

    .radio-group{
      display:flex;
      gap:12px;
      align-items:center;
      flex-wrap:wrap;
    }

    .btns{
      display:flex;
      gap:12px;
      margin-top:6px;
    }

    button{
      border:0;
      padding:10px 14px;
      border-radius:10px;
      cursor:pointer;
      font-weight:600;
      font-size:14px;
    }

    .btn-primary{
      background:var(--accent);
      color:white;
      box-shadow: 0 6px 20px rgba(37,99,235,0.18);
    }

    .btn-ghost{
      background:transparent;
      border:1px solid #e6e9ef;
      color:#111827;
    }

    .help{
      font-size:13px;
      color:var(--muted);
    }

    .notice{
      padding:10px 12px;
      background:#fff7ed;
      border-radius:8px;
      border:1px solid #ffedd5;
      color:#92400e;
      font-size:13px;
    }

    .file {
      display:flex;
      align-items:center;
      gap:12px;
    }

    .error { color: var(--danger); font-size:13px; margin-top:6px; }
    .success { color: var(--success); font-size:13px; margin-top:6px; }
  </style>
</head>
<body>
  <div class="container" role="region" aria-labelledby="formTitle">
    <h1 id="formTitle">Student Enrollment Form</h1>
    <p class="lead">Fill in the student details below. Fields marked with * are required.</p>

    <form id="studentForm" novalidate>
      <!-- personal info -->
      <div class="grid two">
        <div class="field">
          <label for="student_id">Student ID *</label>
          <input id="student_id" name="student_id" type="text" placeholder="e.g. 2025-0001" required>
          <div class="small">Unique ID (school assigned)</div>
        </div>

        <div class="field">
          <label for="dob">Date of Birth *</label>
          <input id="dob" name="dob" type="date" required>
        </div>
      </div>

      <div class="grid three">
        <div class="field">
          <label for="first_name">First Name *</label>
          <input id="first_name" name="first_name" type="text" placeholder="Juan" required>
        </div>
        <div class="field">
          <label for="middle_name">Middle Name</label>
          <input id="middle_name" name="middle_name" type="text" placeholder="S.">
        </div>
        <div class="field">
          <label for="last_name">Last Name *</label>
          <input id="last_name" name="last_name" type="text" placeholder="Dela Cruz" required>
        </div>
      </div>

      <div class="grid two">
        <div class="field">
          <label>Gender *</label>
          <div class="radio-group" role="radiogroup" aria-label="Gender">
            <label><input type="radio" name="gender" value="male" required> Male</label>
            <label><input type="radio" name="gender" value="female"> Female</label>
            <label><input type="radio" name="gender" value="other"> Other</label>
          </div>
        </div>

        <div class="field">
          <label for="course">Course / Program *</label>
          <select id="course" name="course" required>
            <option value="">Select course</option>
            <option value="bsit">BSIT</option>
            <option value="bsba">BSBA</option>
            <option value="bse">BSE</option>
            <option value="bscs">BSCS</option>
          </select>
        </div>
      </div>

      <div class="grid two">
        <div class="field">
          <label for="year_level">Year Level *</label>
          <select id="year_level" name="year_level" required>
            <option value="">Select year</option>
            <option>1st Year</option>
            <option>2nd Year</option>
            <option>3rd Year</option>
            <option>4th Year</option>
          </select>
        </div>

        <div class="field">
          <label for="phone">Phone / Mobile *</label>
          <input id="phone" name="phone" type="tel" placeholder="+63 912 345 6789" pattern="^\+?\d{7,15}$" required>
          <div class="small">Include country code (e.g., +63...). Only digits and + allowed.</div>
        </div>
      </div>

      <div class="field">
        <label for="email">Email *</label>
        <input id="email" name="email" type="email" placeholder="juan@example.com" required>
      </div>

      <div class="field">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="2" placeholder="House no., Street, Barangay, City"></textarea>
      </div>

      <hr style="border:none;border-top:1px dashed #eef2f7;margin:6px 0 12px;">

      <!-- guardian / emergency -->
      <div class="grid two">
        <div class="field">
          <label for="guardian">Parent / Guardian</label>
          <input id="guardian" name="guardian" type="text" placeholder="Name">
        </div>

        <div class="field">
          <label for="emergency_contact">Emergency Contact</label>
          <input id="emergency_contact" name="emergency_contact" type="tel" placeholder="+63 912 345 6789">
        </div>
      </div>

      <!-- file upload -->
      <div class="field">
        <label for="photo">Student Photo (optional)</label>
        <div class="file">
          <input id="photo" name="photo" type="file" accept="image/*">
          <div class="help">JPEG or PNG, max 2MB recommended.</div>
        </div>
      </div>

      <!-- notes -->
      <div class="notice">By submitting, you confirm that the information provided is accurate to the best of your knowledge.</div>

      <!-- submit -->
      <div class="row-center" style="justify-content:space-between; align-items:center;">
        <div>
          <button type="reset" class="btn-ghost">Reset</button>
          <button type="submit" class="btn-primary">Submit Enrollment</button>
        </div>
        <div id="formMsg" aria-live="polite"></div>
      </div>
    </form>
  </div>

  <!-- Minimal JS for validation and friendly messages -->
  <script>
    const form = document.getElementById('studentForm');
    const msg = document.getElementById('formMsg');

    function showMessage(text, type = 'success') {
      msg.textContent = text;
      msg.className = type === 'success' ? 'success' : 'error';
      setTimeout(()=> { msg.textContent = ''; msg.className = ''; }, 6000);
    }

    form.addEventListener('submit', function(e){
      e.preventDefault();

      // Basic HTML5 validity check
      if(!form.checkValidity()){
        // Find first invalid and focus
        const firstInvalid = form.querySelector(':invalid');
        if(firstInvalid) firstInvalid.focus();
        showMessage('Please complete required fields and fix errors.', 'error');
        return;
      }

      // Example: gather form data (you would send to your backend endpoint)
      const data = new FormData(form);

      // Simple example: show preview of submitted name and id
      const name = data.get('first_name') + ' ' + data.get('last_name');
      const id = data.get('student_id') || '(no id)';
      showMessage(`Ready to submit: ${name} — ${id}`, 'success');

      // TODO: Replace with fetch() POST to your server route e.g.
      // fetch('/api/students', { method:'POST', body: data }).then(...)
    });
  </script>
</body>
</html>
