---
name: vibe-tokens
description: Google Stitch style raw design tokenization system. Defines multi-tier token structures (primitives, semantic vibes, component bindings), OKLCH color spaces, fluid typography curves, and dynamic runtime vibe-switching.
---

# 02. Vibe Tokens (Google Stitch Style Raw Tokenization)

This skill governs the design token architecture inspired by Google Stitch and modern design engineering. It separates raw aesthetic primitives from component bindings, enabling instant aesthetic and tactile ("vibe") switching at runtime without rewriting templates.

---

## 1. Three-Tier Token Architecture

```text
┌──────────────────────────────────────────────┐
│  Tier 1: Primitives (Raw Math & Spectrums)   │
│  oklch(0.65 0.24 260), 4px, 8px, cubic-bezier│
└───────────────────────┬──────────────────────┘
                        │
                        ▼
┌──────────────────────────────────────────────┐
│  Tier 2: Vibe / Semantic Tokens (Meaning)     │
│  --vibe-accent, --vibe-surface, --vibe-radius│
└───────────────────────┬──────────────────────┘
                        │
                        ▼
┌──────────────────────────────────────────────┐
│  Tier 3: Component Tokens (Binding)          │
│  --card-bg, --button-shadow, --node-border   │
└──────────────────────────────────────────────┘
```

---

## 2. Token Definitions (CSS & OKLCH Color Space)

Using `oklch()` guarantees perceptual uniformity across lightness and chroma shifts when generating mood variants:

```css
:root {
  /* --- Primitive Scales --- */
  --primitive-white: oklch(1.0 0 0);
  --primitive-black: oklch(0.12 0.01 260);
  
  --primitive-blue-50:  oklch(0.97 0.03 245);
  --primitive-blue-500: oklch(0.58 0.22 250);
  --primitive-blue-900: oklch(0.25 0.15 255);

  --primitive-purple-500: oklch(0.55 0.25 305);
  --primitive-amber-500:  oklch(0.75 0.18 75);

  /* --- Radii Scale --- */
  --radius-xs: 4px;
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 20px;
  --radius-full: 9999px;

  /* --- Spatial Elevation & Shadow Shadows --- */
  --shadow-sm: 0 1px 2px oklch(0 0 0 / 0.06);
  --shadow-md: 0 4px 12px oklch(0 0 0 / 0.08), 0 1px 3px oklch(0 0 0 / 0.04);
  --shadow-lg: 0 12px 28px oklch(0 0 0 / 0.12), 0 2px 8px oklch(0 0 0 / 0.06);
}

/* --- Vibe Profiles --- */

/* Vibe 1: Clean Editorial / University Default */
[data-vibe="editorial"] {
  --vibe-bg: oklch(0.985 0.005 240);
  --vibe-surface: oklch(1.0 0 0);
  --vibe-surface-subtle: oklch(0.96 0.01 240);
  --vibe-border: oklch(0.90 0.01 240);
  --vibe-border-hover: oklch(0.70 0.05 240);
  --vibe-text-primary: oklch(0.20 0.02 260);
  --vibe-text-muted: oklch(0.55 0.02 260);
  --vibe-accent: var(--primitive-blue-500);
  --vibe-accent-glow: oklch(0.58 0.22 250 / 0.25);
  --vibe-radius: var(--radius-md);
  --vibe-font-sans: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

/* Vibe 2: Hyper-Playful / FigJam Vibe */
[data-vibe="playful"] {
  --vibe-bg: oklch(0.97 0.02 95);
  --vibe-surface: oklch(1.0 0 0);
  --vibe-surface-subtle: oklch(0.95 0.04 95);
  --vibe-border: oklch(0.25 0.03 260); /* High contrast bold border */
  --vibe-border-hover: oklch(0.12 0.02 260);
  --vibe-text-primary: oklch(0.15 0.03 260);
  --vibe-text-muted: oklch(0.45 0.03 260);
  --vibe-accent: var(--primitive-amber-500);
  --vibe-accent-glow: oklch(0.75 0.18 75 / 0.35);
  --vibe-radius: var(--radius-lg);
  --vibe-font-sans: "Comic Neue", "Chalkboard SE", "Inter", sans-serif;
}
```

---

## 3. Dynamic Token Injection in JavaScript

Ensure token values can be read and manipulated directly in script modules (for canvas drawing, export, or canvas node labels):

```javascript
export class VibeManager {
  static setVibe(vibeName) {
    document.documentElement.setAttribute('data-vibe', vibeName);
  }

  static getVibeToken(cssVarName) {
    return getComputedStyle(document.documentElement)
      .getPropertyValue(cssVarName)
      .trim();
  }

  static resolveColor(tokenName, fallback = '#000000') {
    const raw = this.getVibeToken(tokenName);
    return raw || fallback;
  }
}
```

---

## 4. Component Token Binding Guidelines

Never hardcode raw colors or pixel radii inside components. Always bind through the `--vibe-*` abstraction:

```css
/* ✅ DO: Connect component tokens to vibe layer */
.canvas-card {
  background-color: var(--vibe-surface);
  border: 1px solid var(--vibe-border);
  border-radius: var(--vibe-radius);
  color: var(--vibe-text-primary);
  box-shadow: var(--shadow-md);
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.canvas-card:hover {
  border-color: var(--vibe-accent);
  box-shadow: 0 0 0 3px var(--vibe-accent-glow), var(--shadow-lg);
}

/* ❌ DON'T: Hardcode hex or direct pixel sizes */
.canvas-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
}
```

---

## 5. Token Hygiene Rules

1. **Lightness Consistency**: Light mode surface lightness must remain `> 0.95`; dark mode surface lightness must remain `< 0.22`.
2. **Text Contrast**: Text tokens must always satisfy WCAG AA contrast ratio ($\ge 4.5:1$) against their paired surface token.
3. **No Magic Numbers**: Any spacing, padding, or elevation must resolve to a step in the primitive scale (`4px`, `8px`, `12px`, `16px`, `24px`, `32px`).
