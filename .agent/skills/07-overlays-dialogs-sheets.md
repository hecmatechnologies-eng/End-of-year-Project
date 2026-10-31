---
name: overlays-dialogs-sheets
description: Modal dialogs, slide-over sheets, and layered overlay architecture. Covers HTML5 native <dialog>, backdrop filter blur, focus trapping with inert, escape key handling, and zero-layout-shift scroll locking.
---

# 07. Overlays, Dialogs & Slide-Over Sheets

This skill defines the architectural patterns, elevation hierarchies, and focus management systems required for modal dialogs, drawers, slide-overs, and floating confirmation prompts.

---

## 1. Global Elevation & Z-Index Token Scale

To eliminate `z-index: 999999` wars, all layered elements must adhere to a strict numeric scale:

```css
:root {
  --z-base: 0;
  --z-sticky: 100;    /* Sticky table headers, navbars */
  --z-dropdown: 200;  /* Select menus, popovers */
  --z-drawer: 800;    /* Slide-over sidebars, bottom sheets */
  --z-backdrop: 900;  /* Scrim overlays */
  --z-modal: 1000;    /* Modal dialog cards */
  --z-toast: 2000;    /* Global toasts, notifications */
  --z-tooltip: 3000;  /* Floating cursor tooltips */
}
```

---

## 2. Native HTML5 `<dialog>` Standard

Modern browsers provide native focus trapping, top-layer rendering, and escape key handling via the `<dialog>` element:

```html
<dialog id="confirm-modal" class="app-dialog" aria-labelledby="modal-title">
  <div class="dialog-content">
    <div class="dialog-header">
      <h3 id="modal-title" class="dialog-title">Delete Project?</h3>
      <button type="button" class="btn-close" onclick="this.closest('dialog').close()" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
      <p>Are you sure you want to delete this course project? This action cannot be undone.</p>
    </div>
    <div class="dialog-footer">
      <button type="button" class="btn btn-secondary btn-md" onclick="this.closest('dialog').close()">
        Cancel
      </button>
      <button type="button" class="btn btn-danger btn-md" id="btn-confirm-delete">
        Delete Project
      </button>
    </div>
  </div>
</dialog>
```

### Dialog Styling & Scrim Backdrop

```css
.app-dialog {
  border: none;
  padding: 0;
  background: transparent;
  max-width: 480px;
  width: calc(100% - 32px);
  margin: auto;
}

/* Scrim / Backdrop */
.app-dialog::backdrop {
  background: oklch(0 0 0 / 0.45);
  backdrop-filter: blur(6px);
  opacity: 0;
  transition: opacity 0.2s ease-out;
}

.app-dialog[open]::backdrop {
  opacity: 1;
}

.dialog-content {
  background-color: var(--vibe-surface);
  border: 1px solid var(--vibe-border);
  border-radius: var(--vibe-radius, 14px);
  box-shadow: var(--shadow-lg);
  overflow: hidden;
  
  /* Spring entrance animation */
  transform: scale(0.94) translateY(12px);
  opacity: 0;
  transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
              opacity 0.2s ease-out;
}

.app-dialog[open] .dialog-content {
  transform: scale(1) translateY(0);
  opacity: 1;
}

.dialog-header {
  padding: 20px 24px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.dialog-body {
  padding: 0 24px 20px;
  color: var(--vibe-text-muted);
  font-size: 14px;
  line-height: 1.5;
}

.dialog-footer {
  padding: 16px 24px;
  background-color: var(--vibe-surface-subtle);
  border-top: 1px solid var(--vibe-border);
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}
```

---

## 3. Zero Cumulative Layout Shift (CLS) Body Scroll Lock

When opening an overlay, disabling page scrollbar can cause the entire page behind it to jump horizontally. Fix this using `scrollbar-gutter`:

```css
html {
  scrollbar-gutter: stable;
}

body.overlay-active {
  overflow: hidden;
}
```

---

## 4. Slide-Over Drawer / Bottom Sheet Pattern

For detailed records, filters, or mobile navigation:

```html
<aside id="side-drawer" class="drawer-panel" data-position="right" aria-hidden="true">
  <div class="drawer-header">
    <h4>Edit Details</h4>
    <button class="btn-close" aria-label="Close drawer"></button>
  </div>
  <div class="drawer-body">
    <!-- Form fields or inspection panels -->
  </div>
</aside>
<div id="drawer-scrim" class="drawer-scrim" aria-hidden="true"></div>
```

```css
.drawer-panel {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: 440px;
  max-width: 100vw;
  background: var(--vibe-surface);
  border-left: 1px solid var(--vibe-border);
  box-shadow: var(--shadow-lg);
  z-index: var(--z-modal);
  
  transform: translateX(100%);
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.drawer-panel[aria-hidden="false"] {
  transform: translateX(0);
}

.drawer-scrim {
  position: fixed;
  inset: 0;
  background: oklch(0 0 0 / 0.4);
  backdrop-filter: blur(4px);
  z-index: var(--z-backdrop);
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.25s ease;
}

.drawer-scrim.is-visible {
  opacity: 1;
  pointer-events: auto;
}
```

---

## 5. Focus Management & HTML5 `inert`

When a custom overlay or drawer is open, background elements must become unreachable via keyboard and screen readers:

```javascript
export class OverlayManager {
  static open(dialogEl, mainAppContainer) {
    // 1. Lock background content
    if (mainAppContainer) mainAppContainer.setAttribute('inert', '');
    document.body.classList.add('overlay-active');

    // 2. Open dialog
    dialogEl.showModal();

    // 3. Listen for close
    dialogEl.addEventListener('close', () => {
      if (mainAppContainer) mainAppContainer.removeAttribute('inert');
      document.body.classList.remove('overlay-active');
    }, { once: true });
  }
}
```
