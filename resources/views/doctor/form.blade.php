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
            --intas-red: #E31E24; --intas-dark-red: #B71C1C;
            --intas-blue: #1A3A6B; --intas-light-blue: #2155A3;
            --intas-gray: #F5F6FA; --intas-border: #DDE1EE;
            --intas-text: #1A1D2E; --intas-muted: #6B7280;
            --intas-white: #FFFFFF;
            --shadow-card: 0 8px 40px rgba(26,58,107,0.13);
            --input-radius: 7px;
            --transition: all 0.22s cubic-bezier(.4,0,.2,1);
        }
        body { font-family: 'Open Sans', sans-serif; background: linear-gradient(135deg, #EEF2FB 0%, #F8F0F0 100%); min-height: 100vh; }

        /* HEADER */
        .header {  padding: 0 32px; display: flex; align-items: center; justify-content: space-between; height: 68px; box-shadow: 0 2px 12px rgba(26,58,107,0.18); position: sticky; top: 0; z-index: 100; }
        .logo-wrap { display: flex; align-items: center; gap: 14px; }
        .intas-logo { height: 42px; width: auto; }
        .brand-divider { width: 1.5px; height: 30px; background: rgba(255,255,255,0.3); }
        .header-badge { background: var(--intas-red); color: #fff; font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; padding: 4px 14px; border-radius: 20px; letter-spacing: 0.08em; text-transform: uppercase; }

        /* PAGE */
        .page-wrap { max-width: 640px; margin: 36px auto 48px; padding: 0 16px; }
        .page-hero { text-align: center; margin-bottom: 28px; }
        .page-hero h1 { font-family: 'Montserrat', sans-serif; font-size: 26px; font-weight: 800; color: var(--intas-blue); margin-bottom: 7px; }
        .red-bar { width: 48px; height: 4px; background: var(--intas-red); border-radius: 2px; margin: 10px auto 0; }

        /* CARD */
        .card { background: var(--intas-white); border-radius: 16px; box-shadow: var(--shadow-card); overflow: hidden; }
        .card-section { padding: 28px 32px; }
        .card-section + .card-section { border-top: 1.5px solid var(--intas-border); }
        .section-title { font-family: 'Montserrat', sans-serif; font-size: 11.5px; font-weight: 700; color: var(--intas-red); text-transform: uppercase; letter-spacing: 0.13em; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
        .section-title::after { content: ''; flex: 1; height: 1.5px; background: var(--intas-border); }

        /* QUOTA BANNER */
        .quota-checking { display: none; font-size: 12.5px; color: var(--intas-muted); align-items: center; gap: 8px; margin-bottom: 14px; }
        .quota-checking.show { display: flex; }
        .mini-spin { width: 13px; height: 13px; border: 2px solid var(--intas-border); border-top-color: var(--intas-light-blue); border-radius: 50%; animation: spin 0.7s linear infinite; }

        .quota-banner { display: none; border-radius: 10px; padding: 14px 16px; margin-bottom: 18px; }
        .quota-banner.show { display: flex; align-items: flex-start; gap: 12px; }
        .quota-banner.full    { background: #FFF1F1; border: 1.5px solid #E31E24; }
        .quota-banner.warning { background: #FFFBEB; border: 1.5px solid #F59E0B; }
        .quota-banner.ok      { background: #F0FDF4; border: 1.5px solid #22C55E; }

        .qb-icon { font-size: 22px; line-height: 1; flex-shrink: 0; margin-top: 1px; }
        .qb-body { flex: 1; }
        .qb-title { font-family: 'Montserrat', sans-serif; font-size: 13px; font-weight: 700; margin-bottom: 3px; }
        .quota-banner.full    .qb-title { color: #B71C1C; }
        .quota-banner.warning .qb-title { color: #92400E; }
        .quota-banner.ok      .qb-title { color: #166534; }
        .qb-sub { font-size: 12px; color: var(--intas-muted); }
        .qb-pill { font-family: 'Montserrat', sans-serif; font-size: 13px; font-weight: 800; padding: 4px 10px; border-radius: 20px; flex-shrink: 0; align-self: center; }
        .quota-banner.full    .qb-pill { background: #FFC5C5; color: #7F1D1D; }
        .quota-banner.warning .qb-pill { background: #FDE68A; color: #78350F; }
        .quota-banner.ok      .qb-pill { background: #BBF7D0; color: #14532D; }

        /* FORM */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 20px; }
        .form-grid .full { grid-column: 1 / -1; }
        .field { display: flex; flex-direction: column; gap: 5px; }
        label { font-size: 12.5px; font-weight: 600; color: var(--intas-blue); }
        label .req { color: var(--intas-red); margin-left: 2px; }

        input[type="text"], input[type="email"], select {
            width: 100%; padding: 10px 14px; font-size: 13.5px; font-family: 'Open Sans', sans-serif;
            color: var(--intas-text); background: var(--intas-gray); border: 1.5px solid var(--intas-border);
            border-radius: var(--input-radius); outline: none; transition: var(--transition);
            -webkit-appearance: none; appearance: none;
        }
        input:focus, select:focus { border-color: var(--intas-light-blue); background: #fff; box-shadow: 0 0 0 3px rgba(33,85,163,0.10); }
        input.is-invalid, select.is-invalid { border-color: var(--intas-red) !important; background: #FFF5F5 !important; }
        input.is-valid { border-color: #22C55E !important; }

        .select-wrap { position: relative; }
        .select-wrap select { padding-right: 38px; cursor: pointer; }
        .select-wrap::after { content: ''; position: absolute; right: 13px; top: 50%; transform: translateY(-50%); border-left: 5px solid transparent; border-right: 5px solid transparent; border-top: 6px solid var(--intas-muted); pointer-events: none; }

        .input-wrap { position: relative; }
        .input-wrap input { padding-right: 38px; }
        .status-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 15px; display: none; }
        .status-icon.show { display: block; }
        .spinner { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; border: 2px solid var(--intas-border); border-top-color: var(--intas-light-blue); border-radius: 50%; animation: spin 0.7s linear infinite; display: none; }
        .spinner.show { display: block; }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }

        .field-error { font-size: 11.5px; color: var(--intas-red); font-weight: 600; display: none; margin-top: 2px; }
        .field-error.show { display: block; }

        /* FOOTER */
        .card-footer { padding: 24px 32px; background: linear-gradient(135deg, var(--intas-blue) 0%, var(--intas-light-blue) 100%); }
        .btn-submit { width: 100%; padding: 14px; background: var(--intas-red); color: #fff; border: none; border-radius: var(--input-radius); font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; letter-spacing: 0.04em; cursor: pointer; transition: var(--transition); box-shadow: 0 4px 16px rgba(227,30,36,0.35); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-submit:hover:not(:disabled) { background: var(--intas-dark-red); transform: translateY(-1px); }
        .btn-submit:disabled { opacity: 0.5; cursor: not-allowed; }

        /* TOAST */
        .toast { position: fixed; top: 80px; right: 24px; background: #fff; border-left: 4px solid #22C55E; border-radius: 10px; box-shadow: 0 8px 30px rgba(0,0,0,0.13); padding: 16px 24px; font-size: 14px; font-weight: 600; color: #166534; display: flex; align-items: center; gap: 10px; z-index: 9999; transform: translateX(120%); transition: transform 0.35s cubic-bezier(.4,0,.2,1); }
        .toast.show { transform: translateX(0); }

        @media (max-width: 580px) {
            .header { padding: 0 16px; }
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

<header class="header">
    <div class="logo-wrap">
        <img src="{{ asset('images/logo.png') }}" alt="Intas Logo" class="intas-logo" onerror="this.style.display='none'">
        <div class="brand-divider"></div>
    </div>
</header>

@if(session('success'))
    <div class="toast show" id="successToast">✅ {{ session('success') }}</div>
    <script>setTimeout(() => document.getElementById('successToast')?.classList.remove('show'), 4000);</script>
@endif

<div class="page-wrap">
    <div class="page-hero">
        <h1>CrossConnect Program Registration</h1>
        <div class="red-bar"></div>
    </div>

    <div class="card">
        <form id="doctorForm" method="POST" action="{{ route('doctor.store') }}" novalidate>
            @csrf

            <!-- SECTION 1: MR Information -->
            <div class="card-section">
                <div class="section-title">MR Information</div>

                {{-- Quota Status --}}
                <div class="quota-checking" id="quotaChecking">
                    <span class="mini-spin"></span> Checking slot availability...
                </div>
                <div class="quota-banner" id="quotaBanner">
                    <span class="qb-icon" id="qbIcon"></span>
                    <div class="qb-body">
                        <div class="qb-title" id="qbTitle"></div>
                        <div class="qb-sub"   id="qbSub"></div>
                    </div>
                    <span class="qb-pill" id="qbPill"></span>
                </div>

                <div class="form-grid">
                    <div class="field full">
                        <label for="unique_number">Unique Number <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="text" id="unique_number" name="unique_number"
                                   placeholder="Enter unique number"
                                   value="{{ old('unique_number') }}" autocomplete="off">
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
                                <option value="NEX5" {{ old('team_code')=='NEX5'?'selected':'' }}>NEX5</option>
                                <option value="SMA4" {{ old('team_code')=='SMA4'?'selected':'' }}>SMA4</option>
                                <option value="SVA2" {{ old('team_code')=='SVA2'?'selected':'' }}>SVA2</option>
                                <option value="VEC3" {{ old('team_code')=='VEC3'?'selected':'' }}>VEC3</option>
                                <option value="XEN1" {{ old('team_code')=='XEN1'?'selected':'' }}>XEN1</option>
                            </select>
                        </div>
                        <span class="field-error" id="err_team_code"></span>
                    </div>

                    <div class="field">
                        <label for="activity_zone">Activity Zone <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select id="activity_zone" name="activity_zone">
                                <option value="">Choose</option>
                                <option value="East"      {{ old('activity_zone')=='East'     ?'selected':'' }}>East</option>
                                <option value="West"      {{ old('activity_zone')=='West'     ?'selected':'' }}>West</option>
                                <option value="North"     {{ old('activity_zone')=='North'    ?'selected':'' }}>North</option>
                                <option value="South - B" {{ old('activity_zone')=='South - B'?'selected':'' }}>South - B</option>
                                <option value="South - H" {{ old('activity_zone')=='South - H'?'selected':'' }}>South - H</option>
                            </select>
                        </div>
                        <span class="field-error" id="err_activity_zone"></span>
                    </div>

                    <div class="field full">
                        <label for="hcp_segment">HCP Segment <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select id="hcp_segment" name="hcp_segment">
                                <option value="">Choose</option>
                                <option value="Residential"     {{ old('hcp_segment')=='Residential'    ?'selected':'' }}>Residential</option>
                                <option value="Non-Residential" {{ old('hcp_segment')=='Non-Residential'?'selected':'' }}>Non-Residential</option>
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
                               placeholder="Dr. Full Name" value="{{ old('doctor_name') }}">
                        <span class="field-error" id="err_doctor_name"></span>
                    </div>

                    <div class="field">
                        <label for="doctor_phone">Phone Number <span class="req">*</span></label>
                        <div class="input-wrap">
                            <input type="text" id="doctor_phone" name="doctor_phone"
                                   placeholder="10-digit mobile" maxlength="10"
                                   value="{{ old('doctor_phone') }}" autocomplete="off">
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
                                   value="{{ old('doctor_email') }}" autocomplete="off">
                            <div class="spinner" id="spin_doctor_email"></div>
                            <span class="status-icon" id="icon_doctor_email"></span>
                        </div>
                        <span class="field-error" id="err_doctor_email"></span>
                    </div>

                    <div class="field full">
                        <label for="doctor_qualification">Qualification <span class="req">*</span></label>
                        <input type="text" id="doctor_qualification" name="doctor_qualification"
                               placeholder="e.g. MBBS, MD" value="{{ old('doctor_qualification') }}">
                        <span class="field-error" id="err_doctor_qualification"></span>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Medical Registration -->
            <div class="card-section">
                <div class="section-title">Medical Registration</div>
                <div class="form-grid">
                    <div class="field">
                        <label for="registration_state">Registration State <span class="req">*</span></label>
                        <input type="text" id="registration_state" name="registration_state"
                               placeholder="State of registration" value="{{ old('registration_state') }}">
                        <span class="field-error" id="err_registration_state"></span>
                    </div>

                    <div class="field">
                        <label for="registration_number">Registration Number <span class="req">*</span></label>
                        <input type="text" id="registration_number" name="registration_number"
                               placeholder="Reg. number" value="{{ old('registration_number') }}">
                        <span class="field-error" id="err_registration_number"></span>
                    </div>

                    <div class="field full">
                        <label for="city">Practicing City <span class="req">*</span></label>
                        <input type="text" id="city" name="city"
                               placeholder="City of practice" value="{{ old('city') }}">
                        <span class="field-error" id="err_city"></span>
                    </div>
                </div>
            </div>

            <!-- FOOTER -->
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
    // ── CONFIG ──────────────────────────────────────────
    const QUOTA    = { 'Residential': 60, 'Non-Residential': 50 };
    const csrf     = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let   quotaFull = false;

    // ── HELPERS ─────────────────────────────────────────
    function showError(id, msg) {
        const el = document.getElementById('err_' + id);
        const inp = document.getElementById(id);
        const ico = document.getElementById('icon_' + id);
        const sp  = document.getElementById('spin_' + id);
        if (el)  { el.textContent = msg; el.classList.add('show'); }
        if (inp) { inp.classList.add('is-invalid'); inp.classList.remove('is-valid'); }
        if (ico) { ico.textContent = '❌'; ico.classList.add('show'); }
        if (sp)  sp.classList.remove('show');
    }
    function clearError(id) {
        const el = document.getElementById('err_' + id);
        const inp = document.getElementById(id);
        if (el)  { el.textContent = ''; el.classList.remove('show'); }
        if (inp) inp.classList.remove('is-invalid');
    }
    function showSuccess(id) {
        const inp = document.getElementById(id);
        const ico = document.getElementById('icon_' + id);
        const el  = document.getElementById('err_' + id);
        const sp  = document.getElementById('spin_' + id);
        if (inp) { inp.classList.add('is-valid'); inp.classList.remove('is-invalid'); }
        if (ico) { ico.textContent = '✅'; ico.classList.add('show'); }
        if (el)  { el.textContent = ''; el.classList.remove('show'); }
        if (sp)  sp.classList.remove('show');
    }
    function showSpinner(id) {
        const sp  = document.getElementById('spin_' + id);
        const ico = document.getElementById('icon_' + id);
        if (sp)  sp.classList.add('show');
        if (ico) ico.classList.remove('show');
    }
    function debounce(fn, ms) {
        let t;
        return function(...a) { clearTimeout(t); t = setTimeout(() => fn.apply(this, a), ms); };
    }

    // ── QUOTA CHECK ─────────────────────────────────────
    async function checkQuota() {
        const tc  = document.getElementById('team_code').value;
        const az  = document.getElementById('activity_zone').value;
        const seg = document.getElementById('hcp_segment').value;
        const banner   = document.getElementById('quotaBanner');
        const checking = document.getElementById('quotaChecking');
        const btn      = document.getElementById('submitBtn');

        // Reset
        banner.className = 'quota-banner';
        quotaFull = false;
        btn.disabled = false;

        if (!tc || !az || !seg) return;

        const limit = QUOTA[seg];
        checking.classList.add('show');

        try {
            const res  = await fetch("{{ route('doctor.checkQuota') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ team_code: tc, activity_zone: az, hcp_segment: seg })
            });
            const data = await res.json();   // { count: N }
            checking.classList.remove('show');

            const count     = data.count;
            const remaining = limit - count;

            document.getElementById('qbPill').textContent = count + ' / ' + limit;

            if (count >= limit) {
                // FULL — block submit
                quotaFull    = true;
                btn.disabled = true;
                document.getElementById('qbIcon').textContent  = '🚫';
                document.getElementById('qbTitle').textContent = seg + ' slots are FULL for ' + tc + ' – ' + az;
                document.getElementById('qbSub').textContent   = 'Maximum ' + limit + ' registrations have been reached. No further entries accepted.';
                banner.className = 'quota-banner show full';
            } else if (remaining <= 10) {
                // WARNING
                document.getElementById('qbIcon').textContent  = '⚠️';
                document.getElementById('qbTitle').textContent = 'Only ' + remaining + ' slot' + (remaining === 1 ? '' : 's') + ' remaining!';
                document.getElementById('qbSub').textContent   = seg + ' · ' + tc + ' · ' + az + ' — filling up fast.';
                banner.className = 'quota-banner show warning';
            } else {
                // OK
                document.getElementById('qbIcon').textContent  = '✅';
                document.getElementById('qbTitle').textContent = remaining + ' slot' + (remaining === 1 ? '' : 's') + ' available';
                document.getElementById('qbSub').textContent   = seg + ' · ' + tc + ' · ' + az;
                banner.className = 'quota-banner show ok';
            }
        } catch(e) {
            checking.classList.remove('show');
        }
    }

    ['team_code','activity_zone','hcp_segment'].forEach(id =>
        document.getElementById(id).addEventListener('change', checkQuota)
    );

    // ── UNIQUE CHECK ────────────────────────────────────
    async function checkUnique(field, value) {
        const res = await fetch("{{ route('doctor.checkUnique') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ field, value })
        });
        return await res.json(); // true = available
    }

    // Unique Number
    document.getElementById('unique_number').addEventListener('input', () => clearError('unique_number'));
    document.getElementById('unique_number').addEventListener('blur', debounce(async function() {
        const val = this.value.trim();
        if (!val) { showError('unique_number', 'Unique number is required'); return; }
        showSpinner('unique_number');
        const ok = await checkUnique('unique_number', val);
        ok ? showSuccess('unique_number') : showError('unique_number', 'This unique number already exists');
    }, 400));

    // Phone
    document.getElementById('doctor_phone').addEventListener('input', function() {
        this.value = this.value.replace(/\D/g,'').slice(0,10);
        clearError('doctor_phone');
    });
    document.getElementById('doctor_phone').addEventListener('blur', debounce(async function() {
        const val = this.value.trim();
        if (!val) { showError('doctor_phone','Phone number is required'); return; }
        if (!/^\d{10}$/.test(val)) { showError('doctor_phone','Must be exactly 10 digits'); return; }
        showSpinner('doctor_phone');
        const ok = await checkUnique('doctor_phone', val);
        ok ? showSuccess('doctor_phone') : showError('doctor_phone','This phone number is already registered');
    }, 400));

    // Email
    document.getElementById('doctor_email').addEventListener('input', () => clearError('doctor_email'));
    document.getElementById('doctor_email').addEventListener('blur', debounce(async function() {
        const val = this.value.trim();
        if (!val) { showError('doctor_email','Email is required'); return; }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) { showError('doctor_email','Enter a valid email address'); return; }
        showSpinner('doctor_email');
        const ok = await checkUnique('doctor_email', val);
        ok ? showSuccess('doctor_email') : showError('doctor_email','This email is already registered');
    }, 400));

    // ── SIMPLE REQUIRED ──────────────────────────────────
    const simpleFields = [
        { id:'team_code',            msg:'Please select a team code' },
        { id:'activity_zone',        msg:'Please select an activity zone' },
        { id:'hcp_segment',          msg:'Please select HCP segment' },
        { id:'doctor_name',          msg:'Doctor name is required' },
        { id:'doctor_qualification', msg:'Qualification is required' },
        { id:'registration_state',   msg:'Registration state is required' },
        { id:'registration_number',  msg:'Registration number is required' },
        { id:'city',                 msg:'City is required' },
    ];
    simpleFields.forEach(({ id, msg }) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('change', () => el.value.trim() ? clearError(id) : showError(id, msg));
        el.addEventListener('blur',   () => el.value.trim() ? clearError(id) : showError(id, msg));
        el.addEventListener('input',  () => clearError(id));
    });

    // ── SUBMIT ───────────────────────────────────────────
    document.getElementById('doctorForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (quotaFull) {
            document.getElementById('quotaBanner').scrollIntoView({ behavior:'smooth', block:'center' });
            return;
        }

        let valid = true;
        simpleFields.forEach(({ id, msg }) => {
            const el = document.getElementById(id);
            if (!el || !el.value.trim()) { showError(id, msg); valid = false; }
        });

        const unVal = document.getElementById('unique_number').value.trim();
        const phVal = document.getElementById('doctor_phone').value.trim();
        const emVal = document.getElementById('doctor_email').value.trim();

        if (!unVal) { showError('unique_number','Unique number is required'); valid = false; }
        if (!phVal) { showError('doctor_phone','Phone number is required'); valid = false; }
        else if (!/^\d{10}$/.test(phVal)) { showError('doctor_phone','Must be exactly 10 digits'); valid = false; }
        if (!emVal) { showError('doctor_email','Email is required'); valid = false; }
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emVal)) { showError('doctor_email','Enter a valid email address'); valid = false; }

        if (!valid) {
            document.querySelector('.is-invalid')?.scrollIntoView({ behavior:'smooth', block:'center' });
            return;
        }

        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg> Verifying...';

        try {
            // Final quota re-check (race-condition guard)
            const qRes  = await fetch("{{ route('doctor.checkQuota') }}", {
                method:'POST',
                headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    team_code:     document.getElementById('team_code').value,
                    activity_zone: document.getElementById('activity_zone').value,
                    hcp_segment:   document.getElementById('hcp_segment').value,
                })
            });
            const qData = await qRes.json();
            const seg   = document.getElementById('hcp_segment').value;
            if (qData.count >= QUOTA[seg]) {
                quotaFull = true;
                await checkQuota();
                btn.disabled = false;
                btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg> Submit Registration';
                document.getElementById('quotaBanner').scrollIntoView({ behavior:'smooth', block:'center' });
                return;
            }

            // Unique checks
            const [unOk, phOk, emOk] = await Promise.all([
                checkUnique('unique_number', unVal),
                checkUnique('doctor_phone',  phVal),
                checkUnique('doctor_email',  emVal),
            ]);
            let ok = true;
            if (!unOk) { showError('unique_number','This unique number already exists'); ok = false; }
            if (!phOk) { showError('doctor_phone','This phone number is already registered'); ok = false; }
            if (!emOk) { showError('doctor_email','This email is already registered'); ok = false; }

            if (!ok) {
                btn.disabled = false;
                btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg> Submit Registration';
                document.querySelector('.is-invalid')?.scrollIntoView({ behavior:'smooth', block:'center' });
                return;
            }

            this.submit();

        } catch(err) {
            btn.disabled = false;
            btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg> Submit Registration';
        }
    });

    // Server-side errors
    @if($errors->any())
    @foreach($errors->messages() as $field => $messages)
    showError('{{ $field }}', '{{ $messages[0] }}');
    @endforeach
    @endif

    // Re-check if old() values exist after failed submit
    @if(old('team_code') && old('activity_zone') && old('hcp_segment'))
    checkQuota();
    @endif
</script>
</body>
</html>
