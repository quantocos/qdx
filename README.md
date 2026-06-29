# Quantocos WordPress Platform

Monorepo containing QMCP and QELM plugins.

## Structure

```
/
├── QMCP/          WordPress MCP server (Novamira fork, rebranded)
│   ├── qmcp.php   Main plugin file
│   ├── includes/  Core abilities, skills, admin
│   ├── assets/    Plugin assets
│   └── ...
├── QELM/          (upcoming)
├── CLAUDE.md      Root agent instructions
└── .gitignore
```

## Plugins

- **QMCP** — Quantocos WordPress MCP. AI agent access to WordPress via MCP protocol. Elementor design system intelligence layer.
- **QELM** — (TBD)

## Development

Each plugin is installed via symlink to a LocalWP site:
```bash
ln -s /path/to/QMCP /path/to/localwp/site/wp-content/plugins/qmcp
```