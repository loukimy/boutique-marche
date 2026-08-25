---
name: Institutional Productivity System
colors:
  surface: '#f8f9fb'
  surface-dim: '#d9dadc'
  surface-bright: '#f8f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f4f6'
  surface-container: '#edeef0'
  surface-container-high: '#e7e8ea'
  surface-container-highest: '#e1e2e4'
  on-surface: '#191c1e'
  on-surface-variant: '#41474e'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#f0f1f3'
  outline: '#72787f'
  outline-variant: '#c1c7cf'
  surface-tint: '#326286'
  primary: '#003857'
  on-primary: '#ffffff'
  primary-container: '#1b4f72'
  on-primary-container: '#92c0e9'
  inverse-primary: '#9dcbf4'
  secondary: '#19648f'
  on-secondary: '#ffffff'
  secondary-container: '#8fcdfe'
  on-secondary-container: '#005782'
  tertiary: '#0e3852'
  on-tertiary: '#ffffff'
  tertiary-container: '#2a4f6a'
  on-tertiary-container: '#9bc0e0'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#cce5ff'
  primary-fixed-dim: '#9dcbf4'
  on-primary-fixed: '#001e31'
  on-primary-fixed-variant: '#154b6d'
  secondary-fixed: '#cbe6ff'
  secondary-fixed-dim: '#8fcdfe'
  on-secondary-fixed: '#001e30'
  on-secondary-fixed-variant: '#004b71'
  tertiary-fixed: '#cbe6ff'
  tertiary-fixed-dim: '#a6cbeb'
  on-tertiary-fixed: '#001e30'
  on-tertiary-fixed-variant: '#244a65'
  background: '#f8f9fb'
  on-background: '#191c1e'
  surface-variant: '#e1e2e4'
typography:
  display:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 24px
  title-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '500'
    lineHeight: 20px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 18px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Inter
    fontSize: 11px
    fontWeight: '500'
    lineHeight: 14px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  unit: 4px
  container-padding: 24px
  gutter: 16px
  toolbar-height: 48px
  ribbon-height: 92px
---

## Brand & Style
This design system is engineered for high-density enterprise environments, drawing inspiration from classical productivity suites and ERP interfaces. The personality is institutional, reliable, and utilitarian, prioritizing information density over decorative flair.

The style is **Corporate / Modern**, characterized by a rigorous white-space economy, clear information hierarchy, and a structured, "sheet-based" visual metaphors. It utilizes a predominantly flat aesthetic with subtle tonal changes to denote depth, ensuring the user remains focused on data entry and processing tasks.

## Colors
The palette is anchored by "Institutional Blue," used strategically for primary actions and navigational branding. 

- **Primary & Interaction:** `#1B4F72` is reserved for key branding and primary calls to action. Use `#236A96` for hover states and `#EAF3F8` for subtle row highlights or selected backgrounds.
- **Surfaces:** The global background uses a cool-neutral `#F5F6F8` to provide contrast against the `#FFFFFF` white containers and cards where active work occurs.
- **Typography:** Primary text maintains a high-contrast `#202124`, while meta-data and labels use `#5F6368` to recede in the visual stack.

## Typography
The system uses **Inter** for its exceptional legibility in data-heavy interfaces. The type scale is intentionally conservative, favoring smaller font sizes (13px–14px) to maximize the amount of information visible on a single screen.

- **Headlines:** Reserved for page titles and section headers.
- **Body:** The standard workhorse size is `body-sm` (13px) for table data and form inputs.
- **Labels:** Caps are avoided; instead, weight (SemiBold) is used to differentiate field labels and table headers from content.

## Layout & Spacing
The layout is **Desktop-First** and follows a 3-tier horizontal navigation model. No vertical sidebars are permitted.

1.  **Level 1 (Top Bar):** Global tools, search, and profile.
2.  **Level 2 (Main Ribbon):** Primary app modules (Items, POS, Invoices). Active states are indicated by a 3px blue underline at the bottom of the tab.
3.  **Level 3 (Contextual Tool Ribbon):** Functional groups related to the active module. Use icon+label pairings.

The grid is fluid within a maximum container width of 1600px. Spacing follows a 4px base unit, with a preference for compact padding (8px or 12px) within components to maintain high density.

## Elevation & Depth
Depth is communicated through **Tonal Layers** and fine borders rather than heavy shadows.

- **Level 0 (Background):** `#F5F6F8` surface.
- **Level 1 (Work Surface):** `#FFFFFF` cards and containers with a 1px border of `#D9DEE5`.
- **Level 2 (Popovers/Modals):** Subtle 4px blur shadows with 10% opacity are permitted only for floating menus or dialogs to separate them from the work surface.

Avoid glassmorphism or neomorphism. The interface should feel flat and physically grounded.

## Shapes
The system uses a **Soft** roundedness profile. Buttons, input fields, and main containers use a 6px radius. This provides a modern touch without sacrificing the professional, "square" feel of an enterprise application. 

Interactive elements (hover states on menu items) should use the same radius to maintain consistency. Status indicators do not use pills; they remain rectangular with a 2px left-accent border.

## Components
- **Buttons:** Primary buttons are solid `#1B4F72` with white text. Secondary buttons use a white background with a `#D9DEE5` border and `#202124` text.
- **Tables:** This is the core component. Use a white background, `#F5F6F8` header rows, and 1px `#D9DEE5` internal borders. Text in cells is `body-sm`. Rows use `#EAF3F8` on hover.
- **Tabs:** Navigation tabs use no background fill. The active state is denoted strictly by a `#1B4F72` underline and bold text.
- **Inputs:** Form fields have a 1px border. On focus, the border changes to `#1B4F72` with a subtle 2px outer glow of `#EAF3F8`.
- **Status Indicators:** Avoid pills. Use a combination of a monochrome icon (e.g., a gray clock for 'Pending') and a thin 3px colored border on the left side of the container or table cell.
- **Contextual Ribbon:** Group related icons together with a vertical divider. Icons should be 20px, outlined, and centered above their labels.