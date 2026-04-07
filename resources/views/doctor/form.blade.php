<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrossConnect | Doctor Registration</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --intas-red: #E31E24;
            --intas-dark-red: #B71C1C;
            --intas-blue: #1A3A6B;
            --intas-light-blue: #2155A3;
            --intas-gray: #F5F6FA;
            --intas-border: #DDE1EE;
            --intas-text: #1A1D2E;
            --intas-muted: #6B7280;
            --intas-white: #FFFFFF;
            --shadow: 0 4px 24px rgba(26,58,107,0.10);
            --shadow-card: 0 8px 40px rgba(26,58,107,0.13);
            --radius: 10px;
            --input-radius: 7px;
            --transition: all 0.22s cubic-bezier(.4,0,.2,1);
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background: linear-gradient(135deg, #EEF2FB 0%, #F8F0F0 100%);
            min-height: 100vh;
            padding: 0;
        }

        /* --- HEADER --- */
        .header {
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            box-shadow: 0 2px 12px rgba(26,58,107,0.18);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        /* Intas SVG Logo */
        .intas-logo {
            height: 42px;
            width: auto;
        }

        .brand-divider {
            width: 1.5px;
            height: 30px;
            background: rgba(255,255,255,0.3);
        }

        .program-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: rgba(255,255,255,0.85);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .header-badge {
            background: var(--intas-red);
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 20px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* --- MAIN --- */
        .page-wrap {
            max-width: 640px;
            margin: 36px auto 48px;
            padding: 0 16px;
        }

        /* Hero text */
        .page-hero {
            text-align: center;
            margin-bottom: 28px;
        }
        .page-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: var(--intas-blue);
            letter-spacing: -0.01em;
            margin-bottom: 7px;
        }
        .page-hero p {
            font-size: 13.5px;
            color: var(--intas-muted);
        }
        .red-bar {
            width: 48px;
            height: 4px;
            background: var(--intas-red);
            border-radius: 2px;
            margin: 10px auto 0;
        }

        /* --- CARD --- */
        .card {
            background: var(--intas-white);
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-section {
            padding: 28px 32px;
        }
        .card-section + .card-section {
            border-top: 1.5px solid var(--intas-border);
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--intas-red);
            text-transform: uppercase;
            letter-spacing: 0.13em;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1.5px;
            background: var(--intas-border);
            border-radius: 1px;
        }

        /* --- FORM GRID --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 20px;
        }
        .form-grid .full {
            grid-column: 1 / -1;
        }

        /* --- FIELD --- */
        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
            position: relative;
        }

        label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--intas-blue);
            letter-spacing: 0.01em;
        }
        label .req {
            color: var(--intas-red);
            margin-left: 2px;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px 14px;
            font-size: 13.5px;
            font-family: 'Open Sans', sans-serif;
            color: var(--intas-text);
            background: var(--intas-gray);
            border: 1.5px solid var(--intas-border);
            border-radius: var(--input-radius);
            outline: none;
            transition: var(--transition);
            -webkit-appearance: none;
            appearance: none;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: var(--intas-light-blue);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(33,85,163,0.10);
        }
        input.is-invalid,
        select.is-invalid {
            border-color: var(--intas-red) !important;
            background: #FFF5F5 !important;
        }
        input.is-valid,
        select.is-valid {
            border-color: #22C55E !important;
        }

        /* select arrow */
        .select-wrap {
            position: relative;
        }
        .select-wrap select {
            padding-right: 38px;
            cursor: pointer;
        }
        .select-wrap::after {
            content: '';
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid var(--intas-muted);
            pointer-events: none;
        }

        /* status icon */
        .input-wrap {
            position: relative;
        }
        .input-wrap input {
            padding-right: 38px;
        }
        .status-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            display: none;
        }
        .status-icon.show { display: block; }

        /* spinner */
        .spinner {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            border: 2px solid var(--intas-border);
            border-top-color: var(--intas-light-blue);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }
        .spinner.show { display: block; }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }

        /* errors */
        .field-error {
            font-size: 11.5px;
            color: var(--intas-red);
            font-weight: 600;
            display: none;
            margin-top: 2px;
        }
        .field-error.show { display: block; }

        /* --- SUBMIT --- */
        .card-footer {
            padding: 24px 32px;
            background: linear-gradient(135deg, var(--intas-blue) 0%, var(--intas-light-blue) 100%);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--intas-red);
            color: #fff;
            border: none;
            border-radius: var(--input-radius);
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 16px rgba(227,30,36,0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: var(--intas-dark-red);
            box-shadow: 0 6px 20px rgba(227,30,36,0.45);
            transform: translateY(-1px);
        }
        .btn-submit:active { transform: translateY(0); }

        /* success toast */
        .toast {
            position: fixed;
            top: 80px;
            right: 24px;
            background: #fff;
            border-left: 4px solid #22C55E;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.13);
            padding: 16px 24px;
            font-size: 14px;
            font-weight: 600;
            color: #166534;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            transform: translateX(120%);
            transition: transform 0.35s cubic-bezier(.4,0,.2,1);
        }
        .toast.show { transform: translateX(0); }

        /* required note */
        .req-note {
            font-size: 12px;
            color: var(--intas-muted);
            text-align: right;
            margin-bottom: 6px;
        }
        .req-note span { color: var(--intas-red); }

        /* responsive */
        @media (max-width: 580px) {
            .header { padding: 0 16px; }
            .program-name { display: none; }
            .brand-divider { display: none; }
            .page-wrap { margin: 20px auto 32px; }
            .card-section { padding: 20px 18px; }
            .card-footer { padding: 18px; }
            .form-grid { grid-template-columns: 1fr; gap: 14px; }
            .form-grid .full { grid-column: 1; }
            .page-hero h1 { font-size: 20px; }
        }
    </style>
</head>
<body>

<!-- HEADER with Intas Logo -->
<header class="header">
    <div class="logo-wrap">
        <img src="{{ asset('images/logo.png') }}" alt="Intas Logo" class="intas-logo" onerror="this.style.display='none'">
        <div class="brand-divider"></div>
    </div>
</header>

<!-- TOAST -->
@if(session('success'))
    <div class="toast show" id="successToast">
        ✅ {{ session('success') }}
    </div>
    <script>setTimeout(() => document.getElementById('successToast')?.classList.remove('show'), 4000);</script>
@endif

<!-- MAIN -->
<div class="page-wrap">
    <div class="page-hero">
        <h1>CrossConnect Program Registration</h1>
        <div class="red-bar"></div>
    </div>

    <div class="card">
        <form id="doctorForm" method="POST" action="{{ route('doctor.store') }}" novalidate>
            @csrf

            <!-- SECTION 1: MR Details -->
            <div class="card-section">
                <div class="section-title">MR Information</div>
                <div class="form-grid">
                    <div class="field full">
                        <label for="unique_number">Unique Number <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="text" id="unique_number" name="unique_number"
                                   placeholder="Enter unique number"
                                   value="{{ old('unique_number') }}"
                                   autocomplete="off">
                            <div class="spinner" id="spin_unique_number"></div>
                            <span class="status-icon" id="icon_unique_number"></span>
                        </div>
                        <span class="field-error" id="err_unique_number"></span>
                    </div>

                    <div class="field">
                        <label for="team_code">Team Code <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select id="team_code" name="team_code">
                                <option value="">Choose</option>
                                <option value="NEX5" {{ old('team_code') == 'NEX5' ? 'selected' : '' }}>NEX5</option>
                                <option value="SMA4" {{ old('team_code') == 'SMA4' ? 'selected' : '' }}>SMA4</option>
                                <option value="SVA2" {{ old('team_code') == 'SVA2' ? 'selected' : '' }}>SVA2</option>
                                <option value="VEC3" {{ old('team_code') == 'VEC3' ? 'selected' : '' }}>VEC3</option>
                                <option value="XEN1" {{ old('team_code') == 'XEN1' ? 'selected' : '' }}>XEN1</option>
                            </select>
                        </div>
                        <span class="field-error" id="err_team_code"></span>
                    </div>

                    <div class="field">
                        <label for="activity_zone">Activity Zone <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select id="activity_zone" name="activity_zone">
                                <option value="">Choose</option>
                                <option value="East" {{ old('activity_zone') == 'East' ? 'selected' : '' }}>East</option>
                                <option value="West" {{ old('activity_zone') == 'West' ? 'selected' : '' }}>West</option>
                                <option value="North" {{ old('activity_zone') == 'North' ? 'selected' : '' }}>North</option>
                                <option value="South - B" {{ old('activity_zone') == 'South - B' ? 'selected' : '' }}>South - B</option>
                                <option value="South - H" {{ old('activity_zone') == 'South - H' ? 'selected' : '' }}>South - H</option>
                            </select>
                        </div>
                        <span class="field-error" id="err_activity_zone"></span>
                    </div>

                    <div class="field full">
                        <label for="hcp_segment">HCP Segment <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select id="hcp_segment" name="hcp_segment">
                                <option value="">Choose</option>
                                <option value="Residential" {{ old('hcp_segment') == 'Residential' ? 'selected' : '' }}>Residential</option>
                                <option value="Non-Residential" {{ old('hcp_segment') == 'Non-Residential' ? 'selected' : '' }}>Non-Residential</option>
                            </select>
                        </div>
                        <span class="field-error" id="err_hcp_segment"></span>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Doctor Details -->
            <div class="card-section">
                <div class="section-title">Doctor Details</div>
                <div class="form-grid">
                    <div class="field full">
                        <label for="doctor_name">Doctor Full Name <span class="req">*</span></label>
                        <input type="text" id="doctor_name" name="doctor_name"
                               placeholder="Dr. Full Name"
                               value="{{ old('doctor_name') }}">
                        <span class="field-error" id="err_doctor_name"></span>
                    </div>

                    <div class="field">
                        <label for="doctor_phone">Phone Number <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="text" id="doctor_phone" name="doctor_phone"
                                   placeholder="10-digit mobile"
                                   maxlength="10"
                                   value="{{ old('doctor_phone') }}"
                                   autocomplete="off">
                            <div class="spinner" id="spin_doctor_phone"></div>
                            <span class="status-icon" id="icon_doctor_phone"></span>
                        </div>
                        <span class="field-error" id="err_doctor_phone"></span>
                    </div>

                    <div class="field">
                        <label for="doctor_email">Email ID <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="email" id="doctor_email" name="doctor_email"
                                   placeholder="doctor@example.com"
                                   value="{{ old('doctor_email') }}"
                                   autocomplete="off">
                            <div class="spinner" id="spin_doctor_email"></div>
                            <span class="status-icon" id="icon_doctor_email"></span>
                        </div>
                        <span class="field-error" id="err_doctor_email"></span>
                    </div>

                    <div class="field full">
                        <label for="doctor_qualification">Qualification <span class="req">*</span></label>
                        <input type="text" id="doctor_qualification" name="doctor_qualification"
                               placeholder="e.g. MBBS, MD"
                               value="{{ old('doctor_qualification') }}">
                        <span class="field-error" id="err_doctor_qualification"></span>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Registration -->
            <div class="card-section">
                <div class="section-title">Medical Registration</div>
                <div class="form-grid">
                    <div class="field">
                        <label for="registration_state">Registration State <span class="req">*</span></label>
                        <input type="text" id="registration_state" name="registration_state"
                               placeholder="State of registration"
                               value="{{ old('registration_state') }}">
                        <span class="field-error" id="err_registration_state"></span>
                    </div>

                    <div class="field">
                        <label for="registration_number">Registration Number <span class="req">*</span></label>
                        <input type="text" id="registration_number" name="registration_number"
                               placeholder="Reg. number"
                               value="{{ old('registration_number') }}">
                        <span class="field-error" id="err_registration_number"></span>
                    </div>

                    <div class="field full">
                        <label for="city">Practicing City <span class="req">*</span></label>
                        <input type="text" id="city" name="city"
                               placeholder="City of practice"
                               value="{{ old('city') }}">
                        <span class="field-error" id="err_city"></span>
                    </div>
                </div>
            </div>

            <!-- FOOTER / SUBMIT -->
            <div class="card-footer">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg>
                    Submit Registration
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    // ---- Utility ----
    function showError(fieldId, msg) {
        const el = document.getElementById('err_' + fieldId);
        const input = document.getElementById(fieldId);
        if (el) { el.textContent = msg; el.classList.add('show'); }
        if (input) { input.classList.add('is-invalid'); input.classList.remove('is-valid'); }
        const icon = document.getElementById('icon_' + fieldId);
        if (icon) { icon.textContent = '❌'; icon.classList.add('show'); }
        const spin = document.getElementById('spin_' + fieldId);
        if (spin) spin.classList.remove('show');
    }

    function clearError(fieldId) {
        const el = document.getElementById('err_' + fieldId);
        if (el) { el.textContent = ''; el.classList.remove('show'); }
        const input = document.getElementById(fieldId);
        if (input) { input.classList.remove('is-invalid'); }
    }

    function showSuccess(fieldId) {
        const input = document.getElementById(fieldId);
        if (input) { input.classList.add('is-valid'); input.classList.remove('is-invalid'); }
        const icon = document.getElementById('icon_' + fieldId);
        if (icon) { icon.textContent = '✅'; icon.classList.add('show'); }
        const el = document.getElementById('err_' + fieldId);
        if (el) { el.textContent = ''; el.classList.remove('show'); }
        const spin = document.getElementById('spin_' + fieldId);
        if (spin) spin.classList.remove('show');
    }

    function showSpinner(fieldId) {
        const spin = document.getElementById('spin_' + fieldId);
        if (spin) spin.classList.add('show');
        const icon = document.getElementById('icon_' + fieldId);
        if (icon) icon.classList.remove('show');
    }

    // ---- Debounce ----
    function debounce(fn, delay) {
        let t;
        return function(...args) { clearTimeout(t); t = setTimeout(() => fn.apply(this, args), delay); };
    }

    // ---- CSRF Token ----
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // ---- Remote Uniqueness Check ----
    async function checkUnique(field, value) {
        const res = await fetch("{{ route('doctor.checkUnique') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ field, value })
        });
        const data = await res.json();
        return data; // true = available, false = taken
    }

    // ---- Unique Number ----
    const uniqueInput = document.getElementById('unique_number');
    uniqueInput.addEventListener('blur', debounce(async function() {
        const val = this.value.trim();
        if (!val) { showError('unique_number', 'Unique number is required'); return; }
        showSpinner('unique_number');
        const ok = await checkUnique('unique_number', val);
        if (!ok) showError('unique_number', 'This unique number already exists');
        else showSuccess('unique_number');
    }, 400));
    uniqueInput.addEventListener('input', () => clearError('unique_number'));

    // ---- Phone ----
    const phoneInput = document.getElementById('doctor_phone');
    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        clearError('doctor_phone');
    });
    phoneInput.addEventListener('blur', debounce(async function() {
        const val = this.value.trim();
        if (!val) { showError('doctor_phone', 'Phone number is required'); return; }
        if (!/^\d{10}$/.test(val)) { showError('doctor_phone', 'Must be exactly 10 digits'); return; }
        showSpinner('doctor_phone');
        const ok = await checkUnique('doctor_phone', val);
        if (!ok) showError('doctor_phone', 'This phone number is already registered');
        else showSuccess('doctor_phone');
    }, 400));

    // ---- Email ----
    const emailInput = document.getElementById('doctor_email');
    emailInput.addEventListener('input', () => clearError('doctor_email'));
    emailInput.addEventListener('blur', debounce(async function() {
        const val = this.value.trim();
        if (!val) { showError('doctor_email', 'Email is required'); return; }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) { showError('doctor_email', 'Enter a valid email address'); return; }
        showSpinner('doctor_email');
        const ok = await checkUnique('doctor_email', val);
        if (!ok) showError('doctor_email', 'This email is already registered');
        else showSuccess('doctor_email');
    }, 400));

    // ---- Simple required fields ----
    const simpleFields = [
        { id: 'team_code', msg: 'Please select a team code' },
        { id: 'activity_zone', msg: 'Please select an activity zone' },
        { id: 'hcp_segment', msg: 'Please select HCP segment' },
        { id: 'doctor_name', msg: 'Doctor name is required' },
        { id: 'doctor_qualification', msg: 'Qualification is required' },
        { id: 'registration_state', msg: 'Registration state is required' },
        { id: 'registration_number', msg: 'Registration number is required' },
        { id: 'city', msg: 'City is required' },
    ];
    simpleFields.forEach(({ id, msg }) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('change', () => {
            if (!el.value.trim()) showError(id, msg);
            else clearError(id);
        });
        el.addEventListener('blur', () => {
            if (!el.value.trim()) showError(id, msg);
            else clearError(id);
        });
        el.addEventListener('input', () => clearError(id));
    });

    // ---- Form submit validation ----
    document.getElementById('doctorForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        let valid = true;

        // Check simple required
        simpleFields.forEach(({ id, msg }) => {
            const el = document.getElementById(id);
            if (!el || !el.value.trim()) { showError(id, msg); valid = false; }
        });

        // unique_number
        const unVal = document.getElementById('unique_number').value.trim();
        if (!unVal) { showError('unique_number', 'Unique number is required'); valid = false; }

        // phone
        const phVal = document.getElementById('doctor_phone').value.trim();
        if (!phVal) { showError('doctor_phone', 'Phone number is required'); valid = false; }
        else if (!/^\d{10}$/.test(phVal)) { showError('doctor_phone', 'Must be exactly 10 digits'); valid = false; }

        // email
        const emVal = document.getElementById('doctor_email').value.trim();
        if (!emVal) { showError('doctor_email', 'Email is required'); valid = false; }
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emVal)) { showError('doctor_email', 'Enter a valid email address'); valid = false; }

        if (!valid) {
            // Scroll to first error
            const firstErr = document.querySelector('.is-invalid');
            if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // Remote checks before final submit
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg> Verifying...';

        try {
            const [unOk, phOk, emOk] = await Promise.all([
                checkUnique('unique_number', unVal),
                checkUnique('doctor_phone', phVal),
                checkUnique('doctor_email', emVal),
            ]);

            let remoteValid = true;
            if (!unOk) { showError('unique_number', 'This unique number already exists'); remoteValid = false; }
            if (!phOk) { showError('doctor_phone', 'This phone number is already registered'); remoteValid = false; }
            if (!emOk) { showError('doctor_email', 'This email is already registered'); remoteValid = false; }

            if (!remoteValid) {
                btn.disabled = false;
                btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg> Submit Registration';
                const firstErr = document.querySelector('.is-invalid');
                if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            this.submit();
        } catch(err) {
            btn.disabled = false;
            btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg> Submit Registration';
        }
    });

    // ---- Laravel validation errors ----
    @if($errors->any())
    @foreach($errors->messages() as $field => $messages)
    showError('{{ $field }}', '{{ $messages[0] }}');
    @endforeach
    @endif
</script>

</body>
</html>
