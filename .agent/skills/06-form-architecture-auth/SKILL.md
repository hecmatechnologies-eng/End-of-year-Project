---
name: form-architecture-auth
description: Form layout architecture and authentication UI engineering. Covers split-hero vs centered card layouts, OAuth social buttons, input anatomy (labels, helper text, error slots), password reveal, 2FA/OTP inputs, and autocomplete integration.
---

# 06. Form Architecture & Authentication Interfaces

This skill defines the visual engineering standards, UX ergonomics, and accessibility patterns for forms, inputs, and authentication flows (Sign In, Sign Up, Password Reset, and Two-Factor Authentication).

---

## 1. Authentication Layout Archetypes

### Pattern A: Split-Screen Hero (Desktop SaaS Standard)
- **Left Pane (50%–60%)**: Immersive brand canvas, dynamic testimonial, product mockup, or animated gradient mesh.
- **Right Pane (40%–50%)**: Focused auth column with clean margins, company logo, and header copy.

### Pattern B: Centered Elevation Card (University / Portal Standard)
- Centered on a subtle tinted background (`var(--vibe-bg)`).
- Max-width strictly constrained between $400\text{px}$ and $440\text{px}$.
- Floating card elevated with `--shadow-lg` and rounded with `--vibe-radius`.

```text
┌──────────────────────────────────────────────┐
│  [Logo / University Crest]                   │
│  Sign in to your account                     │
│  Welcome back! Please enter your details.    │
├──────────────────────────────────────────────┤
│  [ G  Continue with Google ]                 │
│  ─────────────── or continue with ────────── │
│  Email Address *                             │
│  [ ✉ | student@university.edu              ] │
│  Password *                    Forgot?       │
│  [ 🔒 | ••••••••••••••••          | 👁 ]    │
│  [✓] Remember me for 30 days                 │
│  [        Sign In Button (Primary)         ] │
├──────────────────────────────────────────────┤
│  Don't have an account? Sign up              │
└──────────────────────────────────────────────┘
```

---

## 2. Input Field Anatomy & Zero-CLS Error Slots

To prevent visual layout jumps when an error message appears, reserve the vertical slot for validation text:

```html
<div class="form-group" data-state="idle">
  <div class="form-label-row">
    <label for="user-email" class="form-label">Email Address</label>
    <span class="form-required" aria-hidden="true">*</span>
  </div>

  <div class="input-container">
    <span class="input-icon-prefix" aria-hidden="true">
      <i class="bi bi-envelope"></i>
    </span>
    <input
      type="email"
      id="user-email"
      name="email"
      class="form-input"
      placeholder="name@example.com"
      autocomplete="username"
      required
      aria-describedby="email-feedback"
    />
  </div>

  <!-- Reserved message slot prevents layout shift -->
  <div id="email-feedback" class="form-feedback" role="alert">
    <!-- Populated dynamically: "Please enter a valid university email" -->
  </div>
</div>
```

```css
.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 12px;
}

.form-label-row {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-bottom: 6px;
  font-size: 13px;
  font-weight: 600;
  color: var(--vibe-text-primary);
}

.input-container {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon-prefix {
  position: absolute;
  left: 14px;
  color: var(--vibe-text-muted);
  pointer-events: none;
}

.form-input {
  width: 100%;
  height: 42px;
  padding: 0 14px 0 40px; /* Offset for prefix icon */
  font-family: inherit;
  font-size: 14px;
  background-color: var(--vibe-surface);
  border: 1px solid var(--vibe-border);
  border-radius: var(--vibe-radius, 8px);
  color: var(--vibe-text-primary);
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.form-input:focus {
  outline: none;
  border-color: var(--vibe-accent);
  box-shadow: 0 0 0 3px var(--vibe-accent-glow);
}

/* Reserved feedback slot */
.form-feedback {
  min-height: 20px;
  font-size: 12px;
  line-height: 20px;
  color: transparent;
  transition: color 0.15s ease;
}

.form-group[data-state="invalid"] .form-feedback {
  color: oklch(0.60 0.22 25); /* Accessible danger red */
}

.form-group[data-state="invalid"] .form-input {
  border-color: oklch(0.60 0.22 25);
  box-shadow: 0 0 0 3px oklch(0.60 0.22 25 / 0.18);
}
```

---

## 3. Neutralizing Browser Autofill Yellow/Blue Tints

WebKit browsers inject harsh background colors into autofilled inputs. Neutralize this with CSS inset box-shadow:

```css
.form-input:-webkit-autofill,
.form-input:-webkit-autofill:hover,
.form-input:-webkit-autofill:focus {
  -webkit-text-fill-color: var(--vibe-text-primary);
  -webkit-box-shadow: 0 0 0px 1000px var(--vibe-surface) inset;
  transition: background-color 5000s ease-in-out 0s;
}
```

---

## 4. Password Visibility Toggle

Always provide a toggle button so users can verify entered passwords on touch devices:

```javascript
export function initPasswordToggles() {
  document.querySelectorAll('[data-toggle="password"]').forEach((button) => {
    button.addEventListener('click', () => {
      const targetId = button.getAttribute('data-target');
      const input = document.getElementById(targetId);
      if (!input) return;

      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
      
      const icon = button.querySelector('i');
      if (icon) {
        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
      }
    });
  });
}
```

---

## 5. 2FA / OTP 6-Digit Auto-Advancing Input

For multi-factor verification, implement a unified paste-aware 6-box input:

```html
<div class="otp-container" role="group" aria-label="Verification Code">
  <input type="text" inputmode="numeric" maxlength="1" class="otp-box" autofocus />
  <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
  <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
  <span class="otp-separator">—</span>
  <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
  <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
  <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
</div>
```

```javascript
export function initOtpInputs(container) {
  const inputs = Array.from(container.querySelectorAll('.otp-box'));

  inputs.forEach((input, index) => {
    input.addEventListener('input', (e) => {
      const val = e.target.value.replace(/[^0-9]/g, '');
      e.target.value = val ? val[0] : '';
      if (val && index < inputs.length - 1) {
        inputs[index + 1].focus();
      }
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && !e.target.value && index > 0) {
        inputs[index - 1].focus();
      }
    });

    input.addEventListener('paste', (e) => {
      e.preventDefault();
      const pasteData = (e.clipboardData || window.clipboardData)
        .getData('text')
        .replace(/[^0-9]/g, '');
      
      pasteData.split('').slice(0, inputs.length).forEach((char, i) => {
        inputs[i].value = char;
      });
      const nextIndex = Math.min(pasteData.length, inputs.length - 1);
      inputs[nextIndex].focus();
    });
  });
}
```

---

## 6. Autocomplete Best Practices

Always explicitly specify the `autocomplete` attribute to enable password managers (1Password, Bitwarden, iCloud Keychain):

- Login identifier: `autocomplete="username"`
- Current password: `autocomplete="current-password"`
- New password registration: `autocomplete="new-password"`
- OTP token: `autocomplete="one-time-code"`
- Full Name: `autocomplete="name"`
