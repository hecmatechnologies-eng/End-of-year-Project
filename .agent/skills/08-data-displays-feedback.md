---
name: data-displays-feedback
description: Data grids, tables, skeleton loaders, empty states, and toast notifications. Covers tabular numbers, sticky headers, shimmer skeleton loaders, empty state patterns, and floating toast stacks.
---

# 08. Data Displays, Tables & Feedback States

This skill defines the presentation and feedback patterns for complex datasets, tables, skeleton loading shimmers, empty states, and transient toast notification stacks.

---

## 1. High-Density Data Table Architecture

Data tables must balance legibility, vertical alignment, and mobile responsiveness:

```html
<div class="table-container" tabindex="0" role="region" aria-label="Student Enrollments">
  <table class="data-table">
    <thead>
      <tr>
        <th class="col-checkbox"><input type="checkbox" aria-label="Select all" /></th>
        <th class="col-text">Student Name</th>
        <th class="col-text">Course Code</th>
        <th class="col-badge">Status</th>
        <th class="col-numeric">Grade</th>
        <th class="col-actions">Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="col-checkbox"><input type="checkbox" aria-label="Select row" /></td>
        <td class="col-text fw-medium">Timothy Itaagi</td>
        <td class="col-text font-mono text-muted">CS-409</td>
        <td class="col-badge">
          <span class="badge badge-success">Completed</span>
        </td>
        <td class="col-numeric">94.5%</td>
        <td class="col-actions">
          <button class="btn btn-ghost btn-icon-sm" aria-label="Edit record">
            <i class="bi bi-three-dots"></i>
          </button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Table Typography & Alignment Rules

1. **Numeric Column Alignment**: Always right-align numbers and percentages, using `tabular-nums` to ensure decimal points and numbers line up vertically:
   ```css
   .col-numeric {
     text-align: right;
     font-variant-numeric: tabular-nums;
   }
   ```
2. **Sticky Header**: Ensure column headers stay pinned while scrolling through large datasets:
   ```css
   .table-container {
     overflow-x: auto;
     max-height: 560px;
     border: 1px solid var(--vibe-border);
     border-radius: var(--vibe-radius, 10px);
   }

   .data-table thead th {
     position: sticky;
     top: 0;
     z-index: var(--z-sticky, 10);
     background-color: var(--vibe-surface-subtle);
     border-bottom: 2px solid var(--vibe-border);
     font-size: 12px;
     font-weight: 700;
     text-transform: uppercase;
     letter-spacing: 0.04em;
     color: var(--vibe-text-muted);
   }
   ```

---

## 2. Zero-CLS Shimmer Skeleton Loaders

Instead of jarring full-page loading spinners, render skeleton blocks that mirror the exact height and layout of the incoming data:

```html
<div class="skeleton-card" aria-busy="true" aria-label="Loading card content">
  <div class="skeleton-box skeleton-title"></div>
  <div class="skeleton-box skeleton-text"></div>
  <div class="skeleton-box skeleton-text short"></div>
  <div class="skeleton-box skeleton-button"></div>
</div>
```

```css
.skeleton-box {
  background: linear-gradient(
    90deg,
    var(--vibe-surface-subtle) 0%,
    oklch(0.92 0.01 240) 50%,
    var(--vibe-surface-subtle) 100%
  );
  background-size: 200% 100%;
  border-radius: var(--radius-sm, 6px);
  animation: shimmer 1.5s infinite ease-in-out;
}

.skeleton-title {
  height: 22px;
  width: 55%;
  margin-bottom: 12px;
}

.skeleton-text {
  height: 14px;
  width: 100%;
  margin-bottom: 8px;
}

.skeleton-text.short {
  width: 70%;
  margin-bottom: 16px;
}

.skeleton-button {
  height: 38px;
  width: 110px;
}

@keyframes shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}
```

---

## 3. Empty State Architecture

When lists or searches yield zero items, never display a blank container:

```html
<div class="empty-state" role="status">
  <div class="empty-state-icon" aria-hidden="true">
    <i class="bi bi-folder2-open"></i>
  </div>
  <h4 class="empty-state-title">No projects submitted yet</h4>
  <p class="empty-state-desc">
    Your final year course workspace has no active repositories or milestones assigned.
  </p>
  <div class="empty-state-actions">
    <button class="btn btn-primary btn-md">
      <i class="bi bi-plus-lg me-1"></i> Create First Project
    </button>
  </div>
</div>
```

```css
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 64px 24px;
  border: 2px dashed var(--vibe-border);
  border-radius: var(--vibe-radius, 14px);
  background-color: var(--vibe-surface-subtle);
}

.empty-state-icon {
  font-size: 40px;
  color: var(--vibe-text-muted);
  margin-bottom: 16px;
}

.empty-state-title {
  font-size: 18px;
  font-weight: 700;
  color: var(--vibe-text-primary);
  margin-bottom: 8px;
}

.empty-state-desc {
  font-size: 14px;
  color: var(--vibe-text-muted);
  max-width: 380px;
  margin-bottom: 24px;
}
```

---

## 4. Toast Notification Stacks

Transient toasts give reassuring feedback without blocking the user:

```javascript
export class ToastService {
  static container = null;

  static init() {
    if (this.container) return;
    this.container = document.createElement('div');
    this.container.className = 'toast-stack';
    this.container.setAttribute('aria-live', 'polite');
    this.container.setAttribute('role', 'region');
    document.body.appendChild(this.container);
  }

  static show({ message, type = 'info', duration = 4000 }) {
    this.init();
    const toast = document.createElement('div');
    toast.className = `toast-item toast-${type}`;
    toast.innerHTML = `
      <div class="toast-body">${message}</div>
      <button class="toast-close" aria-label="Dismiss">&times;</button>
    `;

    toast.querySelector('.toast-close').onclick = () => toast.remove();
    this.container.appendChild(toast);

    setTimeout(() => {
      toast.classList.add('is-dismissing');
      toast.addEventListener('transitionend', () => toast.remove());
    }, duration);
  }
}
```

```css
.toast-stack {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: var(--z-toast, 2000);
  display: flex;
  flex-direction: column;
  gap: 10px;
  pointer-events: none;
}

.toast-item {
  pointer-events: auto;
  min-width: 300px;
  padding: 12px 16px;
  background: var(--vibe-surface);
  border: 1px solid var(--vibe-border);
  border-radius: var(--vibe-radius, 10px);
  box-shadow: var(--shadow-lg);
  display: flex;
  align-items: center;
  justify-content: space-between;
  transform: translateY(0);
  opacity: 1;
  transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;
}

.toast-item.is-dismissing {
  transform: translateY(10px) scale(0.95);
  opacity: 0;
}
```
