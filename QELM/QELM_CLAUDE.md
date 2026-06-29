# QELM — Claude Code Build Plan
# Elementor Pro GPL + Addon Compilation + shadcn/Radix-equivalent Widget Library
# Phase 1 of Quantocos WordPress Stack

> Read completely before any action. One phase at a time. Ask before assuming.

---

## What QELM Is

QELM is the **shadcn/ui + Radix UI equivalent for Elementor** — a compiled, zero-subscription
widget library that replaces Elementor Pro and every paid addon with a single internal plugin.

Design philosophy: every widget is built with the same rigour as shadcn/ui primitives —
accessible, composable, CSS-variable-driven, and visually world-class. Not Elementor's
default aesthetics. World-class interaction design encoded into drag-and-drop widgets.

```
QELM = ElementorProGPL (base)
     + PRO Elements (community Pro features)
     + Essential Addons Free (compiled in)
     + ElementsKit Free (compiled in)
     + Happy Addons Free (compiled in)
     + QELM Custom Widget Library (your shadcn/radix equivalent)
```

---

## Absolute Rules

1. Read every source file before modifying it
2. One widget at a time — build, test, commit, move on
3. All widget styles use CSS custom properties — zero hardcoded values
4. Every widget passes WCAG AA accessibility minimum
5. Every widget is responsive: 375 / 768 / 1024 / 1280 / 1440
6. GSAP is loaded conditionally — only on pages that use animated widgets
7. No widget registers global CSS that bleeds into other widgets
8. Widget CSS scoped to `.qelm-{widget-name}` namespace always
9. Never touch Elementor core files — extend only via hooks and APIs
10. All widget controls use Elementor's native control system

---

## Repository Structure

```
qelm/
├── qelm.php                          # Main plugin file
├── includes/
│   ├── base/                         # Core infrastructure
│   │   ├── class-qelm-loader.php     # Plugin bootstrap
│   │   ├── class-qelm-assets.php     # Asset management (GSAP, fonts, CSS)
│   │   ├── class-qelm-tokens.php     # CSS token injection per client
│   │   └── class-qelm-icons.php      # Icon system (Lucide + custom SVG)
│   ├── widgets/
│   │   ├── primitives/               # ── TIER 1: shadcn/Radix primitives
│   │   │   ├── button.php
│   │   │   ├── badge.php
│   │   │   ├── card.php
│   │   │   ├── avatar.php
│   │   │   ├── separator.php
│   │   │   ├── label.php
│   │   │   ├── input.php
│   │   │   ├── textarea.php
│   │   │   ├── select.php
│   │   │   ├── checkbox.php
│   │   │   ├── radio-group.php
│   │   │   ├── switch-toggle.php
│   │   │   ├── slider.php
│   │   │   ├── progress.php
│   │   │   ├── skeleton.php
│   │   │   ├── tooltip.php
│   │   │   ├── popover.php
│   │   │   ├── dropdown-menu.php
│   │   │   ├── dialog-modal.php
│   │   │   ├── sheet-drawer.php
│   │   │   ├── alert.php
│   │   │   ├── alert-dialog.php
│   │   │   ├── toast-notification.php
│   │   │   ├── tabs.php
│   │   │   ├── accordion.php
│   │   │   ├── collapsible.php
│   │   │   ├── scroll-area.php
│   │   │   ├── separator.php
│   │   │   ├── aspect-ratio.php
│   │   │   └── command-palette.php
│   │   ├── layout/                   # ── TIER 2: Layout & Structure
│   │   │   ├── bento-grid.php
│   │   │   ├── masonry-grid.php
│   │   │   ├── sticky-section.php
│   │   │   ├── horizontal-scroll.php
│   │   │   ├── fullscreen-section.php
│   │   │   ├── split-layout.php
│   │   │   └── z-stack.php
│   │   ├── navigation/               # ── TIER 3: Navigation
│   │   │   ├── mega-nav.php
│   │   │   ├── sidebar-nav.php
│   │   │   ├── breadcrumb.php
│   │   │   ├── pagination.php
│   │   │   ├── command-menu.php
│   │   │   └── sticky-header.php
│   │   ├── marketing/                # ── TIER 4: Marketing & Conversion
│   │   │   ├── hero-cinematic.php
│   │   │   ├── hero-split.php
│   │   │   ├── hero-minimal.php
│   │   │   ├── hero-video.php
│   │   │   ├── announcement-bar.php
│   │   │   ├── feature-card.php
│   │   │   ├── feature-grid.php
│   │   │   ├── feature-alternating.php
│   │   │   ├── pricing-card.php
│   │   │   ├── pricing-table.php
│   │   │   ├── cta-section.php
│   │   │   ├── cta-banner.php
│   │   │   ├── stat-counter.php
│   │   │   ├── logo-marquee.php
│   │   │   ├── logo-grid.php
│   │   │   ├── testimonial-card.php
│   │   │   ├── testimonial-carousel.php
│   │   │   ├── review-wall.php
│   │   │   ├── team-card.php
│   │   │   ├── team-grid.php
│   │   │   ├── process-steps.php
│   │   │   ├── timeline.php
│   │   │   ├── comparison-table.php
│   │   │   ├── faq-accordion.php
│   │   │   ├── case-study-card.php
│   │   │   └── portfolio-grid.php
│   │   ├── data/                     # ── TIER 5: Data Display
│   │   │   ├── data-table.php
│   │   │   ├── data-card.php
│   │   │   ├── chart-bar.php
│   │   │   ├── chart-line.php
│   │   │   ├── chart-donut.php
│   │   │   ├── metric-card.php
│   │   │   ├── progress-ring.php
│   │   │   └── comparison-bar.php
│   │   ├── media/                    # ── TIER 6: Media
│   │   │   ├── image-comparison.php
│   │   │   ├── image-gallery.php
│   │   │   ├── lightbox.php
│   │   │   ├── video-embed.php
│   │   │   ├── video-hero.php
│   │   │   ├── lottie-player.php
│   │   │   └── hotspot-image.php
│   │   ├── motion/                   # ── TIER 7: Motion & Interaction
│   │   │   ├── gsap-reveal.php
│   │   │   ├── gsap-counter.php
│   │   │   ├── gsap-parallax.php
│   │   │   ├── magnetic-button.php
│   │   │   ├── cursor-follower.php
│   │   │   ├── marquee-text.php
│   │   │   ├── typewriter.php
│   │   │   └── morph-text.php
│   │   ├── immersive/                # ── TIER 8: 3D & Immersive
│   │   │   ├── spline-scene.php
│   │   │   ├── threejs-scene.php
│   │   │   ├── tilt-card.php
│   │   │   ├── glassmorphism-card.php
│   │   │   ├── noise-bg.php
│   │   │   └── gradient-mesh.php
│   │   └── forms/                    # ── TIER 9: Forms & Input
│   │       ├── multi-step-form.php
│   │       ├── search-box.php
│   │       ├── date-picker.php
│   │       ├── file-upload.php
│   │       ├── rating-input.php
│   │       └── otp-input.php
│   └── integrations/                 # GPL source merges
│       ├── elementor-pro-gpl/        # ElementorProGPL source
│       ├── pro-elements/             # PRO Elements source
│       ├── essential-addons/         # EA Free source
│       ├── elementskit/              # EK Free source
│       └── happy-addons/             # HA Free source
├── assets/
│   ├── css/
│   │   ├── qelm-tokens.css           # CSS custom property system
│   │   ├── qelm-base.css             # Global resets for QELM widgets
│   │   └── widgets/                  # Per-widget CSS (loaded conditionally)
│   ├── js/
│   │   ├── qelm-gsap-init.js         # GSAP + ScrollTrigger global init
│   │   └── widgets/                  # Per-widget JS (loaded conditionally)
│   └── icons/
│       └── lucide/                   # Lucide icon SVG sprites
├── admin/
│   ├── settings.php                  # Widget enable/disable panel
│   └── token-editor.php             # Client token override UI
├── QELM_CLAUDE.md                   # This file
└── README.md
```

---

## Phase 1 — Plugin Scaffold & Infrastructure

**Goal:** Empty plugin that loads, registers widget categories, injects token CSS.

### qelm.php header
```php
<?php
/**
 * Plugin Name: QELM — Quantocos Elementor Library
 * Description: Elementor Pro replacement + shadcn/Radix-equivalent widget library.
 * Version: 1.0.0
 * Author: QHIPL
 * License: GPL-3.0
 * Text Domain: qelm
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'QELM_VERSION', '1.0.0' );
define( 'QELM_PATH', plugin_dir_path( __FILE__ ) );
define( 'QELM_URL',  plugin_dir_url( __FILE__ ) );
define( 'QELM_WIDGETS_PATH', QELM_PATH . 'includes/widgets/' );

require_once QELM_PATH . 'includes/base/class-qelm-loader.php';
QELM_Loader::init();
```

### Widget category registration
```php
// In class-qelm-loader.php
add_action( 'elementor/elements/categories_registered', function( $manager ) {
    $manager->add_category( 'qelm-primitives', [
        'title' => 'QELM — Primitives',
        'icon'  => 'fa fa-circle'
    ]);
    $manager->add_category( 'qelm-layout', [
        'title' => 'QELM — Layout',
        'icon'  => 'fa fa-th'
    ]);
    $manager->add_category( 'qelm-navigation', [
        'title' => 'QELM — Navigation',
        'icon'  => 'fa fa-bars'
    ]);
    $manager->add_category( 'qelm-marketing', [
        'title' => 'QELM — Marketing',
        'icon'  => 'fa fa-bullhorn'
    ]);
    $manager->add_category( 'qelm-data', [
        'title' => 'QELM — Data',
        'icon'  => 'fa fa-chart-bar'
    ]);
    $manager->add_category( 'qelm-media', [
        'title' => 'QELM — Media',
        'icon'  => 'fa fa-image'
    ]);
    $manager->add_category( 'qelm-motion', [
        'title' => 'QELM — Motion',
        'icon'  => 'fa fa-magic'
    ]);
    $manager->add_category( 'qelm-immersive', [
        'title' => 'QELM — 3D & Immersive',
        'icon'  => 'fa fa-cube'
    ]);
    $manager->add_category( 'qelm-forms', [
        'title' => 'QELM — Forms',
        'icon'  => 'fa fa-wpforms'
    ]);
});
```

### CSS Token Injection (qelm-tokens.css pattern)
```css
/* Client tokens injected here by QMCP elementor-kit-enforce ability */
/* Default fallback system — always overrideable per client */

:root {
  /* ── BRAND (client-specific, QMCP writes these) */
  --qelm-brand-primary:      #6c63ff;
  --qelm-brand-secondary:    #f093fb;
  --qelm-brand-accent:       #43e97b;

  /* ── SURFACE */
  --qelm-bg:                 #0a0a0a;
  --qelm-surface:            #111118;
  --qelm-surface-2:          #1a1a24;
  --qelm-border:             rgba(255,255,255,0.08);
  --qelm-border-hover:       rgba(255,255,255,0.16);

  /* ── TYPOGRAPHY */
  --qelm-text:               #f5f5f5;
  --qelm-text-muted:         #888899;
  --qelm-text-inverse:       #0a0a0a;
  --qelm-font-display:       'Inter', sans-serif;
  --qelm-font-body:          'Inter', sans-serif;
  --qelm-font-mono:          'JetBrains Mono', monospace;

  /* ── TYPE SCALE */
  --qelm-text-xs:            0.75rem;
  --qelm-text-sm:            0.875rem;
  --qelm-text-base:          1rem;
  --qelm-text-lg:            1.125rem;
  --qelm-text-xl:            1.333rem;
  --qelm-text-2xl:           1.777rem;
  --qelm-text-3xl:           2.369rem;
  --qelm-text-4xl:           3.157rem;
  --qelm-text-display:       clamp(3rem, 6vw, 5.610rem);

  /* ── SPACING */
  --qelm-space-1:            4px;
  --qelm-space-2:            8px;
  --qelm-space-3:            12px;
  --qelm-space-4:            16px;
  --qelm-space-6:            24px;
  --qelm-space-8:            32px;
  --qelm-space-10:           40px;
  --qelm-space-12:           48px;
  --qelm-space-16:           64px;
  --qelm-space-20:           80px;
  --qelm-space-24:           96px;
  --qelm-space-32:           128px;
  --qelm-section:            clamp(48px, 8vw, 128px);

  /* ── RADIUS */
  --qelm-radius-sm:          4px;
  --qelm-radius-md:          8px;
  --qelm-radius-lg:          12px;
  --qelm-radius-xl:          16px;
  --qelm-radius-2xl:         24px;
  --qelm-radius-full:        9999px;

  /* ── SHADOW */
  --qelm-shadow-sm:          0 1px 2px rgba(0,0,0,0.05);
  --qelm-shadow-md:          0 4px 6px -1px rgba(0,0,0,0.15);
  --qelm-shadow-lg:          0 10px 15px -3px rgba(0,0,0,0.2);
  --qelm-shadow-glow:        0 0 40px rgba(108,99,255,0.25);
  --qelm-shadow-glow-brand:  0 0 40px color-mix(in srgb, var(--qelm-brand-primary) 30%, transparent);

  /* ── MOTION */
  --qelm-dur-instant:        100ms;
  --qelm-dur-fast:           150ms;
  --qelm-dur-base:           250ms;
  --qelm-dur-slow:           400ms;
  --qelm-dur-story:          700ms;
  --qelm-ease-snap:          cubic-bezier(0.16, 1, 0.3, 1);
  --qelm-ease-smooth:        cubic-bezier(0.4, 0, 0.2, 1);
  --qelm-ease-spring:        cubic-bezier(0.34, 1.56, 0.64, 1);
  --qelm-ease-bounce:        cubic-bezier(0.68, -0.55, 0.265, 1.55);

  /* ── GLASS */
  --qelm-glass-bg:           rgba(255,255,255,0.04);
  --qelm-glass-border:       rgba(255,255,255,0.08);
  --qelm-glass-blur:         blur(12px);

  /* ── Z-INDEX SCALE */
  --qelm-z-base:             0;
  --qelm-z-raised:           10;
  --qelm-z-dropdown:         100;
  --qelm-z-sticky:           200;
  --qelm-z-overlay:          300;
  --qelm-z-modal:            400;
  --qelm-z-toast:            500;
  --qelm-z-cursor:           9999;
}
```

**Commit:** `feat: plugin scaffold + token system + widget categories`

---

## Phase 2 — GPL Source Integration

**Goal:** Merge the four GPL addon sources under `includes/integrations/`.
Load their widgets under QELM categories, not their original categories.

```bash
# Clone sources into integrations/
git clone https://github.com/ElementorProGPL/elementor-pro-gpl \
  includes/integrations/elementor-pro-gpl --depth=1

git clone https://github.com/proelements/proelements \
  includes/integrations/pro-elements --depth=1

# Essential Addons, ElementsKit, Happy Addons from WP.org zips
# Download, extract, copy src only (strip their boilerplate)
```

### Widget namespace remapping
```php
// In class-qelm-loader.php
// Re-register all integration widgets under QELM categories
// Strip their admin menus, upsell notices, tracking calls

add_action( 'elementor/widgets/register', function( $manager ) {
    // Load integration widgets with namespace override
    // Each integration wrapped in try/catch — one failure never kills QELM
    require_once QELM_PATH . 'includes/integrations/loader.php';
});
```

**Commit:** `feat: GPL integration sources merged`

---

## Phase 3 — Primitives Tier (shadcn equivalents)

These are the **Radix/shadcn primitives translated into Elementor widgets**.
The philosophy: same interaction quality, same accessibility, same CSS variable system —
but drag-and-drop in Elementor instead of copy-paste React.

### Widget anatomy (every widget follows this pattern)

```php
<?php
// Example: button.php
class QELM_Widget_Button extends \Elementor\Widget_Base {

    public function get_name()        { return 'qelm-button'; }
    public function get_title()       { return 'Button'; }
    public function get_icon()        { return 'eicon-button'; }
    public function get_categories()  { return ['qelm-primitives']; }
    public function get_keywords()    { return ['button', 'cta', 'link']; }

    // Dependency declaration (conditional loading)
    public function get_style_depends()  { return ['qelm-button']; }
    public function get_script_depends() { return []; } // no JS for button

    protected function register_controls() {
        // ── CONTENT TAB ──────────────────────────────────
        $this->start_controls_section( 'content', [
            'label' => 'Content',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'text', [
            'label'   => 'Label',
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Get Started',
        ]);
        $this->add_control( 'link', [
            'label'       => 'Link',
            'type'        => \Elementor\Controls_Manager::URL,
            'placeholder' => 'https://example.com',
        ]);
        $this->add_control( 'variant', [
            'label'   => 'Variant',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'primary',
            'options' => [
                'primary'   => 'Primary (filled)',
                'secondary' => 'Secondary (outlined)',
                'ghost'     => 'Ghost',
                'link'      => 'Link',
                'destructive' => 'Destructive',
            ],
        ]);
        $this->add_control( 'size', [
            'label'   => 'Size',
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'md',
            'options' => [
                'sm' => 'Small',
                'md' => 'Medium',
                'lg' => 'Large',
                'xl' => 'XL',
            ],
        ]);
        $this->add_control( 'icon', [
            'label' => 'Icon (optional)',
            'type'  => \Elementor\Controls_Manager::ICONS,
        ]);
        $this->add_control( 'icon_position', [
            'label'   => 'Icon Position',
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'  => [ 'icon' => 'eicon-h-align-left' ],
                'right' => [ 'icon' => 'eicon-h-align-right' ],
            ],
            'default' => 'right',
            'condition' => [ 'icon[value]!' => '' ],
        ]);
        $this->add_control( 'full_width', [
            'label'        => 'Full Width',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'full',
        ]);
        $this->add_control( 'loading', [
            'label'        => 'Loading State',
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'description'  => 'Preview loading spinner state',
        ]);

        $this->end_controls_section();

        // ── STYLE TAB ────────────────────────────────────
        $this->start_controls_section( 'style', [
            'label' => 'Style',
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'custom_bg', [
            'label' => 'Background Override',
            'type'  => \Elementor\Controls_Manager::COLOR,
        ]);
        $this->add_control( 'custom_text', [
            'label' => 'Text Override',
            'type'  => \Elementor\Controls_Manager::COLOR,
        ]);
        $this->add_control( 'radius_override', [
            'label'      => 'Border Radius Override',
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s       = $this->get_settings_for_display();
        $variant = esc_attr( $s['variant'] );
        $size    = esc_attr( $s['size'] );
        $full    = $s['full_width'] ? ' qelm-btn--full' : '';
        $loading = $s['loading']    ? ' qelm-btn--loading' : '';
        $classes = "qelm-btn qelm-btn--{$variant} qelm-btn--{$size}{$full}{$loading}";

        $tag  = ! empty( $s['link']['url'] ) ? 'a' : 'button';
        $href = ! empty( $s['link']['url'] )
            ? 'href="' . esc_url( $s['link']['url'] ) . '"' : '';
        $target = ( ! empty( $s['link']['is_external'] ) ) ? ' target="_blank" rel="noopener"' : '';
        $aria_busy = $s['loading'] ? ' aria-busy="true"' : '';

        echo "<{$tag} class=\"{$classes}\" {$href}{$target}{$aria_busy}>";

        if ( $loading === ' qelm-btn--loading' ) {
            echo '<span class="qelm-btn__spinner" aria-hidden="true"></span>';
        }

        if ( ! empty( $s['icon']['value'] ) && $s['icon_position'] === 'left' ) {
            \Elementor\Icons_Manager::render_icon( $s['icon'], ['aria-hidden' => 'true'] );
        }

        echo '<span class="qelm-btn__label">' . esc_html( $s['text'] ) . '</span>';

        if ( ! empty( $s['icon']['value'] ) && $s['icon_position'] === 'right' ) {
            \Elementor\Icons_Manager::render_icon( $s['icon'], ['aria-hidden' => 'true'] );
        }

        echo "</{$tag}>";
    }
}
```

### Button CSS (assets/css/widgets/button.css)
```css
/* Scoped to .qelm-btn — never bleeds */
.qelm-btn {
  display:          inline-flex;
  align-items:      center;
  justify-content:  center;
  gap:              var(--qelm-space-2);
  padding:          0 var(--qelm-space-6);
  border:           1px solid transparent;
  border-radius:    var(--qelm-radius-md);
  font-family:      var(--qelm-font-body);
  font-weight:      600;
  letter-spacing:   0.01em;
  cursor:           pointer;
  text-decoration:  none;
  white-space:      nowrap;
  transition:
    background      var(--qelm-dur-fast) var(--qelm-ease-smooth),
    color           var(--qelm-dur-fast) var(--qelm-ease-smooth),
    border-color    var(--qelm-dur-fast) var(--qelm-ease-smooth),
    box-shadow      var(--qelm-dur-fast) var(--qelm-ease-smooth),
    transform       var(--qelm-dur-fast) var(--qelm-ease-snap);
  user-select:      none;
  -webkit-font-smoothing: antialiased;
}

/* Sizes */
.qelm-btn--sm { height: 32px; padding: 0 var(--qelm-space-3); font-size: var(--qelm-text-sm); }
.qelm-btn--md { height: 40px; padding: 0 var(--qelm-space-6); font-size: var(--qelm-text-sm); }
.qelm-btn--lg { height: 48px; padding: 0 var(--qelm-space-8); font-size: var(--qelm-text-base); }
.qelm-btn--xl { height: 56px; padding: 0 var(--qelm-space-10); font-size: var(--qelm-text-lg); }

/* Variants */
.qelm-btn--primary {
  background: var(--qelm-brand-primary);
  color:      var(--qelm-text-inverse);
}
.qelm-btn--primary:hover {
  background: color-mix(in srgb, var(--qelm-brand-primary) 85%, black);
  transform:  translateY(-1px);
  box-shadow: var(--qelm-shadow-glow-brand);
}
.qelm-btn--primary:active { transform: translateY(0); box-shadow: none; }

.qelm-btn--secondary {
  background:   transparent;
  color:        var(--qelm-brand-primary);
  border-color: var(--qelm-brand-primary);
}
.qelm-btn--secondary:hover {
  background: color-mix(in srgb, var(--qelm-brand-primary) 10%, transparent);
  transform:  translateY(-1px);
}

.qelm-btn--ghost {
  background: transparent;
  color:      var(--qelm-text);
}
.qelm-btn--ghost:hover {
  background: rgba(255,255,255,0.06);
}

.qelm-btn--link {
  background:      transparent;
  color:           var(--qelm-brand-primary);
  border-color:    transparent;
  padding-left:    0;
  padding-right:   0;
  text-decoration: underline;
  text-underline-offset: 3px;
}

.qelm-btn--destructive {
  background: #ef4444;
  color:      #fff;
}
.qelm-btn--destructive:hover {
  background: #dc2626;
  transform:  translateY(-1px);
}

/* States */
.qelm-btn--full       { width: 100%; }
.qelm-btn--loading    { pointer-events: none; opacity: 0.75; }
.qelm-btn:disabled,
.qelm-btn[disabled]   { opacity: 0.4; pointer-events: none; cursor: not-allowed; }

/* Focus ring (WCAG AA) */
.qelm-btn:focus-visible {
  outline:        2px solid var(--qelm-brand-primary);
  outline-offset: 2px;
}

/* Loading spinner */
.qelm-btn__spinner {
  width:  16px;
  height: 16px;
  border: 2px solid currentColor;
  border-top-color: transparent;
  border-radius: 50%;
  animation: qelm-spin 0.6s linear infinite;
}
@keyframes qelm-spin { to { transform: rotate(360deg); } }

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
  .qelm-btn { transition: none; }
  .qelm-btn:hover { transform: none; }
  .qelm-btn__spinner { animation: none; }
}
```

---

## Full Custom Widget Registry

### TIER 1 — Primitives (shadcn/Radix equivalents)

| Widget | shadcn equivalent | Interaction | Key controls |
|--------|------------------|-------------|--------------|
| `qelm-button` | Button | Hover lift, loading state, magnetic optional | Variant, size, icon, full-width, loading |
| `qelm-badge` | Badge | None / pulse animation | Variant, dot indicator, count, pulse |
| `qelm-card` | Card | Hover lift, border glow | Header/body/footer zones, hover FX |
| `qelm-avatar` | Avatar | None | Image, fallback initials, size, status dot |
| `qelm-avatar-group` | AvatarGroup | Stagger reveal | Count, overflow +N label |
| `qelm-separator` | Separator | None | Orientation, label, style (solid/dashed/gradient) |
| `qelm-label` | Label | None | Required indicator, helper text |
| `qelm-input` | Input | Focus ring, validation states | Type, placeholder, icon, clear button, validation |
| `qelm-textarea` | Textarea | Auto-resize | Rows, resize, character count |
| `qelm-select` | Select | Dropdown animation | Options, searchable, multi |
| `qelm-checkbox` | Checkbox | Check animation | Indeterminate state, label, description |
| `qelm-radio-group` | RadioGroup | Selection animation | Options, layout (stack/row) |
| `qelm-switch` | Switch | Slide toggle | Label, size, on/off labels |
| `qelm-slider` | Slider | Drag thumb | Min/max, step, marks, value display |
| `qelm-progress` | Progress | Fill animation | Value, animated, label, colour |
| `qelm-skeleton` | Skeleton | Shimmer | Shape (text/card/avatar/image), count |
| `qelm-tooltip` | Tooltip | Fade in/out | Content, trigger, position, delay |
| `qelm-popover` | Popover | Scale in/out | Trigger, content, position |
| `qelm-dropdown` | DropdownMenu | Slide down | Items, icons, dividers, keyboard nav |
| `qelm-dialog` | Dialog | Scale + blur backdrop | Trigger, title, content, footer buttons |
| `qelm-sheet` | Sheet | Slide in | Side (left/right/top/bottom), width |
| `qelm-alert` | Alert | None | Variant (info/success/warning/error), icon |
| `qelm-alert-dialog` | AlertDialog | Blur backdrop | Title, description, confirm/cancel |
| `qelm-toast` | Toast | Slide + fade | Message, variant, duration, action |
| `qelm-tabs` | Tabs | Underline slide | Items, animated indicator, vertical option |
| `qelm-accordion` | Accordion | Height animation | Items, multi/single, icon position |
| `qelm-collapsible` | Collapsible | Height animation | Trigger, content |
| `qelm-scroll-area` | ScrollArea | Custom scrollbar | Height, orientation |
| `qelm-aspect-ratio` | AspectRatio | None | Ratio, content type |
| `qelm-command` | Command | Spotlight modal | Items, groups, keyboard nav |

### TIER 2 — Layout

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-bento-grid` | Bento grid | CSS Grid with spanning cells, hover FX per cell |
| `qelm-masonry-grid` | Masonry | CSS column-count masonry, filterable |
| `qelm-sticky-section` | Sticky | GSAP pin, scrub-linked content |
| `qelm-horizontal-scroll` | H-scroll | GSAP horizontal scroll section |
| `qelm-fullscreen-section` | Fullscreen | 100vh section, vertical centering modes |
| `qelm-split-layout` | Split | 50/50 or custom ratio, sticky one side |
| `qelm-z-stack` | Z-stack | Overlapping layers with z-index control |

### TIER 3 — Navigation

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-mega-nav` | Mega menu | Dropdown panels, icon+desc items, WCAG keyboard nav |
| `qelm-sidebar-nav` | Sidebar | Collapsible groups, active state, icons |
| `qelm-breadcrumb` | Breadcrumb | Schema markup, separator, icon support |
| `qelm-pagination` | Pagination | Previous/next/numbered, AJAX option |
| `qelm-command-menu` | Command palette | Cmd+K trigger, fuzzy search, keyboard nav |
| `qelm-sticky-header` | Sticky header | Scroll-aware shrink, transparent-to-solid |

### TIER 4 — Marketing

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-hero-cinematic` | Cinematic hero | Full-bleed, GSAP entry, parallax depth layers |
| `qelm-hero-split` | Split hero | 50/50 text+media, stagger animation |
| `qelm-hero-minimal` | Minimal hero | Centred, oversized type, subtle motion |
| `qelm-hero-video` | Video hero | Autoplay bg video, poster fallback |
| `qelm-announcement-bar` | Announcement | Dismissable, CTA, countdown option |
| `qelm-feature-card` | Feature card | Icon/number, hover glow, GSAP stagger |
| `qelm-feature-grid` | Feature grid | 3-col/4-col responsive, icon options |
| `qelm-feature-alternating` | Alternating | Image+text zigzag, scroll reveals |
| `qelm-pricing-card` | Pricing card | Recommended badge, feature list, CTA |
| `qelm-pricing-table` | Pricing table | Multi-tier comparison, toggle monthly/annual |
| `qelm-cta-section` | CTA section | Centered, gradient bg option, conversion-optimised |
| `qelm-cta-banner` | CTA banner | Full-width strip, sticky option |
| `qelm-stat-counter` | Stat counter | GSAP count-up on viewport enter, suffix/prefix |
| `qelm-logo-marquee` | Logo marquee | Infinite scroll, pause-on-hover, speed control |
| `qelm-logo-grid` | Logo grid | Static grid, grayscale-to-colour hover |
| `qelm-testimonial-card` | Testimonial | Avatar, rating stars, company logo |
| `qelm-testimonial-carousel` | Carousel | Auto-play, drag, keyboard nav |
| `qelm-review-wall` | Review wall | Masonry grid, filter by rating |
| `qelm-team-card` | Team card | Photo, role, social links, hover reveal |
| `qelm-team-grid` | Team grid | Filterable by department |
| `qelm-process-steps` | Process | Numbered, horizontal/vertical, icon support |
| `qelm-timeline` | Timeline | Vertical/horizontal, alternating, scroll reveal |
| `qelm-comparison-table` | Comparison | Competitor table, check/cross marks |
| `qelm-faq-accordion` | FAQ | Schema markup, search filter, group support |
| `qelm-case-study-card` | Case study | Result metric, client logo, category |
| `qelm-portfolio-grid` | Portfolio | Filter by category, lightbox, masonry option |

### TIER 5 — Data Display

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-data-table` | Data table | Sort, filter, pagination, responsive scroll |
| `qelm-data-card` | Data card | Key-value pairs, inline icon, copy button |
| `qelm-chart-bar` | Bar chart | Chart.js powered, animated, responsive |
| `qelm-chart-line` | Line chart | Multi-series, tooltip, Chart.js |
| `qelm-chart-donut` | Donut chart | Legend, centre label, Chart.js |
| `qelm-metric-card` | Metric | Big number, trend indicator, sparkline |
| `qelm-progress-ring` | Progress ring | SVG circle, animated fill, label |
| `qelm-comparison-bar` | Comparison | Side-by-side bars, percentage labels |

### TIER 6 — Media

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-image-comparison` | Before/After | Drag handle slider, keyboard accessible |
| `qelm-image-gallery` | Gallery | Masonry/grid/carousel, lightbox |
| `qelm-lightbox` | Lightbox | Native-feeling overlay, swipe, keyboard |
| `qelm-video-embed` | Video | YouTube/Vimeo/self-hosted, poster, autoplay |
| `qelm-video-hero` | Video hero | Autoplay bg, overlay, mute toggle |
| `qelm-lottie-player` | Lottie | Scroll-triggered, hover, loop control |
| `qelm-hotspot-image` | Hotspot | Clickable pins on image, tooltip/popup |

### TIER 7 — Motion (GSAP-powered)

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-gsap-reveal` | Reveal wrapper | Wraps any widget with scroll-triggered reveal |
| `qelm-gsap-counter` | Counter | Count-up on viewport, prefix/suffix/decimals |
| `qelm-gsap-parallax` | Parallax | Y/X/rotation/scale on scroll, speed control |
| `qelm-magnetic-button` | Magnetic | Mouse-tracking push/pull effect on CTA |
| `qelm-cursor-follower` | Cursor | Custom cursor with label change on hover targets |
| `qelm-marquee-text` | Text marquee | Infinite scroll text, speed, pause-on-hover |
| `qelm-typewriter` | Typewriter | Multiple strings, cursor blink, loop |
| `qelm-morph-text` | Morph text | SVG text morphing between strings |

### TIER 8 — Immersive

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-spline-scene` | Spline 3D | Embed URL, responsive, pointer events control |
| `qelm-threejs-scene` | Three.js | GLTF model, lighting, OrbitControls, scroll rotate |
| `qelm-tilt-card` | 3D tilt | Mouse-tracking CSS perspective tilt |
| `qelm-glassmorphism-card` | Glass card | backdrop-filter blur, border gradient |
| `qelm-noise-bg` | Noise texture | SVG noise overlay, grain intensity |
| `qelm-gradient-mesh` | Mesh gradient | CSS radial gradient mesh, animated option |

### TIER 9 — Forms

| Widget | Concept | Key feature |
|--------|---------|-------------|
| `qelm-multi-step-form` | Multi-step | Progress indicator, validation per step |
| `qelm-search-box` | Search | Live AJAX search, results dropdown |
| `qelm-date-picker` | Date picker | Flatpickr powered, range support |
| `qelm-file-upload` | File upload | Drag-and-drop, progress, file type validation |
| `qelm-rating-input` | Rating | Star/heart/number, half-star option |
| `qelm-otp-input` | OTP | 4/6-digit split input, auto-advance |

---

## Phase 4 — GSAP Asset Manager

```php
// class-qelm-assets.php
// GSAP loaded ONLY on pages with motion widgets
// Detected via Elementor's get_script_depends() per widget

class QELM_Assets {
    const GSAP_VERSION = '3.12.5';
    const GSAP_CDN     = 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/';

    public static function register() {
        wp_register_script(
            'gsap',
            self::GSAP_CDN . 'gsap.min.js',
            [], self::GSAP_VERSION, true
        );
        wp_register_script(
            'gsap-scroll-trigger',
            self::GSAP_CDN . 'ScrollTrigger.min.js',
            ['gsap'], self::GSAP_VERSION, true
        );
        wp_register_script(
            'gsap-flip',
            self::GSAP_CDN . 'Flip.min.js',
            ['gsap'], self::GSAP_VERSION, true
        );
        wp_register_script(
            'chart-js',
            'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js',
            [], '4.4.0', true
        );

        // QELM global init (handles reduced motion, ScrollTrigger defaults)
        wp_register_script(
            'qelm-init',
            QELM_URL . 'assets/js/qelm-gsap-init.js',
            ['gsap', 'gsap-scroll-trigger'], QELM_VERSION, true
        );
    }
}
```

---

## Phase 5 — Admin Panel

**Widget toggle page** — enable/disable per widget group.
No UX overhead per client — defaults are all on, turn off what's irrelevant.

```
QELM Settings
├── Primitives      [toggle all] [individual toggles]
├── Layout          [toggle all] [individual toggles]
├── Navigation      [toggle all] [individual toggles]
├── Marketing       [toggle all] [individual toggles]
├── Data            [toggle all] [individual toggles]
├── Media           [toggle all] [individual toggles]
├── Motion          [toggle all] [individual toggles]
├── Immersive       [toggle all] [individual toggles]
├── Forms           [toggle all] [individual toggles]
└── Integrations
    ├── ElementorProGPL   [on/off]
    ├── PRO Elements      [on/off]
    ├── Essential Addons  [on/off]
    ├── ElementsKit       [on/off]
    └── Happy Addons      [on/off]
```

---

## Phase 6 — QMCP Integration Points

QMCP's `elementor-kit-enforce` ability reads QELM token system.
APRIL can:

```
1. Write client brand tokens → qelm-tokens.css via QMCP write-file
2. Query which QELM widgets are active → QMCP execute-php
3. Enable/disable widget groups per site → QMCP execute-php (update_option)
4. Inject custom CSS per widget → QMCP write-file into assets/css/client/
5. Generate new custom widget scaffold → QMCP write-file into includes/widgets/custom/
```

QMCP skill to add: `qelm-widget-builder.md`
Gives APRIL the widget anatomy pattern so it can scaffold new widgets from a brief.

---

## Build Sequence

```
Week 1   Plugin scaffold (qelm.php, loader, assets, tokens, categories)
         GPL integrations merged + namespaced
         5 primitive widgets (button, badge, card, tabs, accordion)

Week 2   10 more primitives (dialog, sheet, tooltip, select, input, etc.)
         4 layout widgets (bento-grid, fullscreen, split, horizontal-scroll)
         3 navigation widgets (mega-nav, breadcrumb, sticky-header)

Week 3   12 marketing widgets (heroes ×4, feature-card, stat-counter,
         logo-marquee, testimonial-card, pricing-card, faq-accordion,
         cta-section, process-steps)

Week 4   Motion tier (gsap-reveal, counter, parallax, magnetic, marquee)
         Immersive tier (spline, threejs, tilt-card, glass-card)
         Admin panel (widget toggle, token editor stub)

Week 5   Data tier (data-table, metric-card, charts ×3)
         Media tier (image-comparison, gallery, video-hero, lottie)
         Forms tier (multi-step, file-upload, date-picker)

Week 6   Full integration test on one Envato kit
         QMCP ability: qelm-widget-builder.md skill
         Performance audit: no widget adds >10KB uncompressed CSS
         Accessibility audit: all primitives pass WCAG AA
```

---

## Quality Gates Per Widget

Before any widget is committed:

```
□ Widget name follows qelm-{tier}-{name} convention
□ CSS scoped to .qelm-{name} — zero global bleed
□ All values use --qelm-* CSS variables (zero hardcoded)
□ Responsive: 375 / 768 / 1024 / 1280 tested
□ Focus states visible (outline: 2px solid var(--qelm-brand-primary))
□ prefers-reduced-motion handled (transitions set to none)
□ Assets declared in get_style_depends() / get_script_depends()
□ render() uses esc_html / esc_url / esc_attr on all output
□ No PHP notices/warnings on WP_DEBUG mode
□ Elementor editor preview matches front-end render
```
