# QDX — Quantocos Digital Experience

Decoupled WordPress platform with integrated AI, security, and headless capabilities.

## Structure

```
/QDX/
├── QMCP/        WordPress MCP server (Novamira fork) — AI agent access, Elementor design intelligence
├── QELM/        Elementor widget library — shadcn/Radix-equivalent for WordPress
└── README.md    This file
```

## Plugins

| Plugin | Purpose |
|--------|---------|
| **QMCP** | MCP server for AI agent control of WordPress. Elementor kit enforcement, Supabase audit logging, RBAC autonomy tiers, skill sync |
| **QELM** | Elementor Pro replacement + widget library. ~90 widgets across 9 tiers. CSS-variable-driven, WCAG AA, GSAP motion |

## Roadmap

- **QDX-RAG** — Retrieval-Augmented Generation addon for site-wide AI chat and search
- **QDX-Secure** — Security hardening layer (rate limiting, intent detection, audit trail)
- **QDX-Headless** — Decoupled frontend mode (Next.js/Nuxt ready, WP as headless CMS)
- **QDX-Multi** — Multisite network management via QMCP abilities

## Development

```bash
# Symlink plugins to LocalWP
ln -s /path/to/QDX/QMCP /path/to/localwp/site/wp-content/plugins/qmcp
ln -s /path/to/QDX/QELM /path/to/localwp/site/wp-content/plugins/qelm
```