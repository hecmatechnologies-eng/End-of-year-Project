---
name: component-primitives-buttons
description: Button systems and atomic component primitives. Covers visual hierarchies (primary, secondary, ghost, destructive), state machines, zero-shift loading spinners, focus rings, optical alignment, and accessible disabled patterns.
---

# 05. Component Primitives & Button Systems

This skill defines the architectural standards, sizing metrics, state machines, and accessibility patterns for core interactive primitives—with particular focus on robust button design systems.

---

## 1. Visual Hierarchy & Semantic Roles

Every interface requires a disciplined hierarchy so users immediately recognize the primary action:

| Variant | Role | Surface Style | Use Case |
| :--- | :--- | :--- | :--- |
| **Primary** | High visual weight | Solid accent color (`var(--vibe-accent)`) with high contrast text | Main conversion action (e.g. "Save", "Submit", "Create") |
| **Secondary** | Medium visual weight | Surface-tinted or muted background (`var(--vibe-surface-subtle)`) with subtle border | Supporting actions (e.g. "Cancel", "Save Draft", "Back") |
| **Ghost / Tertiary** | Low visual weight | Transparent background, visible on hover/focus | Nav links, icon buttons, table action triggers |
| **Destructive** | Warning / Danger | Bold red/crimson (`oklch(0.55 0.22 25)`) | Irreversible operations (e.g. "Delete Account", "Purge") |

---

## 2. Sizing Scale & Optical Metrics

Buttons must align with the 8pt spatial grid while maintaining ergonomic tap targets ($44\text{px}+$ on touch devices):

```css
/* Base Primitive Setup */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-family: var(--vibe-font-sans, system-ui);
  font-weight: 600;
  line-height: 1;
  text-decoration: none;
  cursor: pointer;
  user-select: none;
  white-space: nowrap;
  border: 1px solid transparent;
  border-radius: var(--vibe-radius, 10px);
  position: relative;
  transition: transform 0.15s cubic-bezier(0.34, 1.56, 0.64, 1),
              background-color 0.15s ease,
              border-color 0.15s ease,
              box-shadow 0.15s ease;
}

/* Sizing Modifiers */
.btn-sm {
  height: 32px;
  padding: 0 12px;
  font-size: 13px;
  letter-spacing: -0.01em;
}

.btn-md {
  height: 40px;
  padding: 0 18px;
  font-size: 14px;
  letter-spacing: -0.015em;
}

.btn-lg {
  height: 48px;
  padding: 0 24px;
  font-size: 16px;
  letter-spacing: -0.02em;
}

/* Square Aspect for Icon-Only Buttons */
.btn-icon-sm { width: 32px; height: 32px; padding: 0; }
.btn-icon-md { width: 40px; height: 40px; padding: 0; }
.btn-icon-lg { width: 48px; height: 48px; padding: 0; }
```

---

## 3. The 6-State Lifecycle Machine

Interactive buttons cycle through six discrete states:

```text
[ idle ] ──hover──> [ hover ] ──press──> [ active ]
   │                    │                     │
   └───focus-visible────┴─────────────────────┘
   │
   ├──async-trigger──> [ loading ]
   │
   └──condition-lock─> [ disabled ]
```

### State Styling Rules

1. **Hover**:
   ```css
   .btn-primary:hover {
     filter: brightness(1.08);
     box-shadow: 0 4px 12px var(--vibe-accent-glow), var(--shadow-sm);
   }
   ```
2. **Active (Physical Compression)**:
   ```css
   .btn:active {
     transform: scale(0.97);
     transition-duration: 0.05s;
   }
   ```
3. **Focus-Visible (Keyboard Access Only)**:
   Never remove outlines without a replacement. Use double-offset focus rings:
   ```css
   .btn:focus-visible {
     outline: 2px solid var(--vibe-accent);
     outline-offset: 2px;
   }
   ```

---

## 4. Zero Cumulative Layout Shift (CLS) Loading Pattern

When an async request begins, the button must show a spinner **without changing width or height**:

```html
<button class="btn btn-primary btn-md is-loading" aria-busy="true">
  <span class="btn-spinner" aria-hidden="true"></span>
  <span class="btn-label">Save Changes</span>
</button>
```

```css
/* Preserve dimensions and hide label visually during loading */
.btn.is-loading {
  pointer-events: none;
  cursor: wait;
}

.btn.is-loading .btn-label {
  opacity: 0;
  visibility: hidden;
}

.btn .btn-spinner {
  display: none;
  position: absolute;
  width: 18px;
  height: 18px;
  border: 2px solid currentColor;
  border-right-color: transparent;
  border-radius: 50%;
  animation: btn-spin 0.65s linear infinite;
}

.btn.is-loading .btn-spinner {
  display: inline-block;
}

@keyframes btn-spin {
  to { transform: rotate(360deg); }
}
```

---

## 5. Accessible Disabled States (`aria-disabled` vs `disabled`)

- **HTML `disabled` Attribute**: Removes element from the tab order and mutes mouse events completely. The user cannot inspect or discover *why* the button is inactive.
- **Better UX Pattern (`aria-disabled="true"`)**: Keeps the element focusable so screen readers announce its status, and allows a dynamic tooltip to explain requirements (e.g. "Please fill in password to proceed").

```css
.btn[aria-disabled="true"] {
  opacity: 0.55;
  filter: grayscale(0.5);
  cursor: not-allowed;
  pointer-events: auto; /* Allows hover tooltip */
}
```

---

## 6. Implementation Checklist

- [ ] One clear primary button per card or screen section.
- [ ] Icon-only buttons always include `aria-label="Action Name"` or visually hidden `<span class="visually-hidden">`.
- [ ] Focus rings utilize `:focus-visible` (suppressing ring on mouse click, displaying on Tab navigation).
- [ ] Spinners preserve the button's exact bounding box dimensions.
