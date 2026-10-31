---
name: micro-interactions
description: Dynamic tooltips, spring physics, tactile click feedback, and cursor magnetic interactions. Implements damped harmonic oscillation equations, viewport collision auto-flipping, and delightful UI ergonomics.
---

# 03. Micro-Interactions (Dynamic Tooltips, Spring Physics & Tactile Clicks)

This skill provides physics equations, interaction models, and styling patterns to create juicy, tactile, and responsive micro-interactions (spring physics, dynamic tooltips, magnetic snapping, and tactile click states).

---

## 1. Damped Harmonic Oscillator (Spring Physics Solver)

Real-world interfaces feel natural when animated with physical springs rather than linear or standard bezier curves:

$$F = -k x - c v$$

Where:
- $k$ = Spring stiffness (e.g., $180 - 300$)
- $c$ = Damping coefficient (e.g., $18 - 28$)
- $m$ = Mass (typically $1.0$)
- $x$ = Displacement from target
- $v$ = Velocity

### Analytical Spring Solver (JavaScript)

```javascript
export class Spring {
  constructor({ stiffness = 220, damping = 22, mass = 1 } = {}) {
    this.k = stiffness;
    this.c = damping;
    this.m = mass;
    this.current = 0;
    this.target = 0;
    this.velocity = 0;
  }

  setTarget(newTarget) {
    this.target = newTarget;
  }

  // Step simulation forward by dt (seconds, e.g. 1/60 = 0.016)
  step(dt = 0.016) {
    const displacement = this.current - this.target;
    const springForce = -this.k * displacement;
    const dampingForce = -this.c * this.velocity;
    const acceleration = (springForce + dampingForce) / this.m;

    this.velocity += acceleration * dt;
    this.current += this.velocity * dt;

    const isSettled = Math.abs(this.velocity) < 0.001 && Math.abs(displacement) < 0.001;
    if (isSettled) {
      this.current = this.target;
      this.velocity = 0;
    }

    return { value: this.current, settled: isSettled };
  }
}
```

---

## 2. Dynamic Floating Tooltip Positioning (Auto-Collision & Flip)

Tooltips must dynamically reposition themselves if they collide with the browser edges:

```javascript
export function positionFloatingTooltip(anchorEl, tooltipEl, { offset = 8 } = {}) {
  const anchorRect = anchorEl.getBoundingClientRect();
  const tipRect = tooltipEl.getBoundingClientRect();

  // Preferred position: Top Centered
  let top = anchorRect.top - tipRect.height - offset;
  let left = anchorRect.left + (anchorRect.width / 2) - (tipRect.width / 2);

  // 1. Collision Top -> Flip to Bottom
  if (top < 10) {
    top = anchorRect.bottom + offset;
    tooltipEl.setAttribute('data-placement', 'bottom');
  } else {
    tooltipEl.setAttribute('data-placement', 'top');
  }

  // 2. Collision Left/Right -> Clamp inside viewport
  const viewportWidth = window.innerWidth;
  if (left < 10) {
    left = 10;
  } else if (left + tipRect.width > viewportWidth - 10) {
    left = viewportWidth - tipRect.width - 10;
  }

  tooltipEl.style.transform = `translate3d(${Math.round(left)}px, ${Math.round(top)}px, 0)`;
}
```

### Tooltip CSS with Spring Entrance

```css
.dynamic-tooltip {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 10000;
  pointer-events: none;
  background-color: var(--vibe-surface-dark, #1e293b);
  color: #ffffff;
  padding: 6px 12px;
  border-radius: var(--radius-sm, 8px);
  font-size: 12px;
  font-weight: 500;
  white-space: nowrap;
  box-shadow: var(--shadow-md);
  
  opacity: 0;
  transform: translate3d(0, 0, 0) scale(0.92);
  transition: opacity 0.15s cubic-bezier(0.16, 1, 0.3, 1),
              transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.dynamic-tooltip[data-visible="true"] {
  opacity: 1;
  transform: translate3d(0, 0, 0) scale(1);
}
```

---

## 3. Tactile Click & Gesture Responses

High-craft interactions provide immediate physical tactile feedback:

1. **Active Compression (`:active`)**: Press down scales to `0.95` with zero delay.
2. **Spring Rebound**: On release, scales to `1.03` before settling at `1.0`.

```css
.tactile-button {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 18px;
  border-radius: var(--vibe-radius, 12px);
  background: var(--vibe-surface);
  border: 1px solid var(--vibe-border);
  box-shadow: 0 2px 0 var(--vibe-border);
  cursor: pointer;
  user-select: none;
  
  transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
              box-shadow 0.15s ease,
              background-color 0.15s ease;
}

/* Hover: subtle float */
.tactile-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 0 var(--vibe-border), var(--shadow-sm);
}

/* Active: direct physical depression */
.tactile-button:active {
  transform: translateY(2px) scale(0.97);
  box-shadow: 0 0 0 var(--vibe-border);
  transition: transform 0.05s ease-out;
}
```

---

## 4. Magnetic Snapping & Drag Feel

When dragging an item over a potential connect port or grid line:
- Calculate Euclidean distance $d = \sqrt{(x_2 - x_1)^2 + (y_2 - y_1)^2}$.
- If $d < \text{threshold}$ (e.g. $16px$), snap coordinates to target with a spring easing.
- Trigger subtle scale pop on the snap target (`scale(1.15)` for 120ms).
