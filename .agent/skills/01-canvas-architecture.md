---
name: canvas-architecture
description: Infinite workspace and spatial layout architecture (FigJam style). Covers world-to-screen coordinate mapping, zoom-to-cursor math, viewport pan/zoom matrices, spatial indexing (QuadTree), and viewport culling.
---

# 01. Canvas Architecture (Infinite Workspace & Spatial Layout)

This skill provides the architectural foundation and mathematical algorithms for implementing a high-performance, infinite 2D canvas workspace in the style of FigJam, Miro, and Figma.

---

## 1. Dual Coordinate Systems

An infinite workspace relies on two distinct coordinate spaces:

1. **Screen / Viewport Space**:
   - The pixel coordinate relative to the user's display viewport (e.g., `(e.clientX, e.clientY)` or bounding box relative).
   - Origin `(0, 0)` is fixed at the top-left corner of the container.
2. **World Space**:
   - The continuous coordinate space where persistent objects (nodes, sticky notes, shapes, connectors) reside.
   - Origin `(0, 0)` is an arbitrary reference point on the canvas.

### Coordinate Transform Equations

```javascript
// Viewport State
const viewport = {
  panX: 0,    // Horizontal translation in screen pixels
  panY: 0,    // Vertical translation in screen pixels
  scale: 1.0, // Zoom multiplier (e.g., 0.1 to 5.0)
};

// Convert Screen Coordinates (Mouse/Touch) to World Coordinates
function screenToWorld(screenX, screenY, viewport) {
  return {
    x: (screenX - viewport.panX) / viewport.scale,
    y: (screenY - viewport.panY) / viewport.scale,
  };
}

// Convert World Coordinates to Screen Coordinates (DOM / Overlay)
function worldToScreen(worldX, worldY, viewport) {
  return {
    x: worldX * viewport.scale + viewport.panX,
    y: worldY * viewport.scale + viewport.panY,
  };
}
```

---

## 2. Zoom-to-Cursor Algorithm

When zooming in or out (e.g., mouse wheel or pinch gesture), the canvas must zoom relative to the mouse pointer position rather than the center or `(0, 0)`.

```javascript
function handleWheelZoom(event, containerRect, viewport, config = { minZoom: 0.1, maxZoom: 5.0, zoomFactor: 0.0015 }) {
  event.preventDefault();

  // Mouse position relative to canvas container
  const mouseScreenX = event.clientX - containerRect.left;
  const mouseScreenY = event.clientY - containerRect.top;

  // 1. Calculate world position under mouse BEFORE zoom
  const worldPointBefore = screenToWorld(mouseScreenX, mouseScreenY, viewport);

  // 2. Compute new scale clamped between bounds
  const delta = -event.deltaY * config.zoomFactor;
  const newScale = Math.min(
    Math.max(viewport.scale * (1 + delta), config.minZoom),
    config.maxZoom
  );

  // 3. Adjust pan so that worldPoint remains under the cursor AFTER zoom
  viewport.panX = mouseScreenX - worldPointBefore.x * newScale;
  viewport.panY = mouseScreenY - worldPointBefore.y * newScale;
  viewport.scale = newScale;

  return viewport;
}
```

---

## 3. Spatial Indexing & Viewport Culling

Rendering thousands of DOM nodes simultaneously destroys frame rates. Viewport culling ensures only elements visible within the current camera frustum are rendered.

### Viewport Frustum Bounding Box

```javascript
function getVisibleWorldBounds(viewport, containerWidth, containerHeight, padding = 100) {
  const topLeft = screenToWorld(-padding, -padding, viewport);
  const bottomRight = screenToWorld(containerWidth + padding, containerHeight + padding, viewport);

  return {
    minX: topLeft.x,
    minY: topLeft.y,
    maxX: bottomRight.x,
    maxY: bottomRight.y,
  };
}

function isNodeVisible(nodeBounds, visibleBounds) {
  return !(
    nodeBounds.maxX < visibleBounds.minX ||
    nodeBounds.minX > visibleBounds.maxX ||
    nodeBounds.maxY < visibleBounds.minY ||
    nodeBounds.minY > visibleBounds.maxY
  );
}
```

### Spatial Partitioning (QuadTree / Spatial Hash)
- Store all node geometries in a 2D spatial index (such as Flatbush, RBush, or QuadTree).
- On each camera pan/zoom tick, query the index with `getVisibleWorldBounds()`.
- Mount/render only the queried node IDs.

---

## 4. Infinite Dot / Grid Pattern (CSS Background Math)

Render an infinite dot grid without drawing infinite DOM elements by aligning the CSS background to the viewport transform:

```css
.canvas-grid {
  --grid-size: 24px;
  --grid-color: rgba(0, 0, 0, 0.08);
  
  background-image: radial-gradient(var(--grid-color) 1px, transparent 1px);
  background-size: calc(var(--grid-size) * var(--scale)) calc(var(--grid-size) * var(--scale));
  background-position: calc(var(--pan-x) * 1px) calc(var(--pan-y) * 1px);
}
```

---

## 5. Implementation Checklist

- [ ] Maintain single source of truth for `viewport = { panX, panY, scale }`.
- [ ] Apply CSS transforms to the world container using `transform: translate3d(panX px, panY px, 0) scale(scale)`.
- [ ] Set `transform-origin: 0 0` on the transformed root layer.
- [ ] Implement spatial culling when node count exceeds 150 items.
- [ ] Clamp zoom levels between `0.05x` and `4.0x` to avoid floating-point breakdown.
