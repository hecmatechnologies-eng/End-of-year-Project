---
name: reactive-performance
description: 60+ FPS rendering optimization and multi-threaded layer isolation for interactive canvases. Covers GPU compositor layers, RAF event batching, Web Worker offloading, and object pooling to eliminate GC frame drops.
---

# 04. Reactive Performance (60+ FPS Multi-Threaded Layer Isolation)

This skill provides performance architectural patterns to guarantee consistent 60+ FPS interaction on complex workspaces with hundreds of dynamic objects.

---

## 1. Multi-Threaded & Multi-Layer Separation

To maintain 60 FPS, avoid rendering everything into a single monolithic DOM tree or single canvas. Isolate into distinct visual planes:

```text
┌────────────────────────────────────────────────────────┐
│ Layer 5: UI HUD & Toolbars (Fixed Screen Space)       │
├────────────────────────────────────────────────────────┤
│ Layer 4: Selection Marquee & Cursors (Interaction)     │
├────────────────────────────────────────────────────────┤
│ Layer 3: Canvas Nodes / Cards (Transformed DOM)        │
├────────────────────────────────────────────────────────┤
│ Layer 2: Connector Lines & Arrows (SVG / 2D Canvas)    │
├────────────────────────────────────────────────────────┤
│ Layer 1: Infinite Background Grid (GPU Shader/CSS)    │
└────────────────────────────────────────────────────────┘
```

### CSS GPU Promotion

Promote moving layers to hardware-accelerated compositor surfaces to prevent expensive full-window repaints:

```css
/* Container for world elements */
.canvas-world-layer {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  transform-origin: 0 0;
  
  /* Hardware acceleration & layer isolation */
  will-change: transform;
  transform: translate3d(var(--pan-x), var(--pan-y), 0) scale(var(--scale));
  contain: layout style;
}

/* Individual canvas nodes */
.canvas-node {
  position: absolute;
  contain: layout style paint; /* Prevents layout thrashing outside node bounds */
  backface-visibility: hidden;
}
```

---

## 2. RequestAnimationFrame (RAF) Event Batching

**Never** mutate DOM styles directly inside high-frequency event listeners (`mousemove`, `pointermove`, `wheel`, `touchmove`). Batch updates into a single RAF tick:

```javascript
class CanvasRenderLoop {
  constructor(renderCallback) {
    this.renderCallback = renderCallback;
    this.isDirty = false;
    this.rafId = null;
    this.pendingViewport = { panX: 0, panY: 0, scale: 1 };
  }

  requestUpdate(panX, panY, scale) {
    this.pendingViewport.panX = panX;
    this.pendingViewport.panY = panY;
    this.pendingViewport.scale = scale;

    if (!this.isDirty) {
      this.isDirty = true;
      this.rafId = requestAnimationFrame(this.tick.bind(this));
    }
  }

  tick() {
    this.isDirty = false;
    this.renderCallback(this.pendingViewport);
  }

  destroy() {
    if (this.rafId) cancelAnimationFrame(this.rafId);
  }
}
```

---

## 3. Offloading Heavy Computation to Web Workers

Keep the main thread idle ($\le 5\text{ms}$ frame budget) by running layout algorithms (e.g. force-directed graph placement, spatial search, Markdown parsing) inside a Web Worker:

```javascript
// worker-spatial.js
self.onmessage = function (e) {
  const { type, payload } = e.data;
  
  if (type === 'QUERY_VISIBLE_NODES') {
    const { bounds, nodes } = payload;
    const visibleIds = [];
    
    for (let i = 0; i < nodes.length; i++) {
      const node = nodes[i];
      if (
        node.x + node.w >= bounds.minX &&
        node.x <= bounds.maxX &&
        node.y + node.h >= bounds.minY &&
        node.y <= bounds.maxY
      ) {
        visibleIds.push(node.id);
      }
    }
    
    self.postMessage({ type: 'VISIBLE_NODES_RESULT', visibleIds });
  }
};
```

---

## 4. Object Pooling (Zero-GC Vector Allocations)

Garbage collection spikes cause noticeable micro-stutters during continuous pan/zoom operations. Re-use vector objects instead of instantiating new objects on every frame:

```javascript
export class VectorPool {
  constructor(size = 50) {
    this.pool = Array.from({ length: size }, () => ({ x: 0, y: 0 }));
    this.index = 0;
  }

  acquire(x = 0, y = 0) {
    if (this.index >= this.pool.length) {
      this.pool.push({ x: 0, y: 0 });
    }
    const vec = this.pool[this.index++];
    vec.x = x;
    vec.y = y;
    return vec;
  }

  reset() {
    this.index = 0;
  }
}
```

---

## 5. Performance Budget & Guardrails

- **Frame Budget**: Target `< 16.67ms` per frame (or `< 8.33ms` on 120Hz ProMotion displays).
- **Layout Thrashing**: Never interleave style writes (`element.style.left = ...`) and layout reads (`element.offsetHeight`). Batch reads first, then writes.
- **Pointer Events**: Attach `pointerdown` to individual nodes, but bind `pointermove` and `pointerup` globally to `window` with `{ passive: true }` where possible.
