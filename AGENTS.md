# FAQ Tab for WooCommerce Plugin Guidance

## Product and compatibility

- This is an addon integrating BWL Advanced FAQ Manager FAQ posts into WooCommerce product pages. Preserve the parent plugin and WooCommerce integration unless a task explicitly changes it.
- The README states a minimum BWL Advanced FAQ Manager version of 3.0.0, WordPress 6.0+, and PHP 8.2+; verify current code and release metadata before changing supported versions.
- Preserve existing product FAQ assignment, drag-and-drop ordering, searchable accordion, pagination, product columns, and quick/bulk edit behavior unless the task explicitly asks for a change.

## Working in this repository

- Inspect the current branch, worktree, and related implementation before editing.
- Follow the existing PHP namespaces, Composer autoloading, JavaScript/CSS source layout, translation domain, and WordPress/WooCommerce conventions.
- Keep generated/build output and local-only files out of commits unless explicitly required.
- Do not add credentials or environment-specific secrets to the repository.
- Run focused checks available in the project for changed code; avoid unrelated refactors.
- Do not commit or push unless explicitly requested.

## Notes folder

- `notes/` contains analysis, business projections, and proposed product roadmaps. Treat these as planning context, not approved implementation requirements.
- Use `notes/IMPLEMENTATION_GUIDE.md` and `notes/QUICK_REFERENCE_CHECKLIST.md` when relevant, but confirm their suggestions against the current codebase and task scope.
- Keep `notes/` and this `AGENTS.md` out of deployment sync.
