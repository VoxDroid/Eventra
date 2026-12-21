# Contributing to Eventra

Thank you for contributing to **Eventra**. Every contribution helps keep the platform reliable, accessible, and maintainable.

## Development Workflow

1. Fork the repository and create a descriptive feature branch from `main` (for example, `feat/venue-export` or `fix/calendar-timezone`).
2. Install dependencies (`composer install && npm install`) and follow [docs/INSTALLATION.md](docs/INSTALLATION.md).
3. Keep commits focused, atomic, and GPG-signed (`git commit -S`).
4. Ensure all local quality gates pass before opening a Pull Request:
   ```bash
   # 100.00% Line, Branch, Region, Function, and Class coverage across app/
   php scripts/run_xdebug_coverage.php "$(which php-xdebug)" /tmp/eventra_coverage.cov 2
   php scripts/verify_coverage.php /tmp/eventra_coverage.cov

   # Static analysis & code style
   ./vendor/bin/phpstan analyze --memory-limit=1G
   ./vendor/bin/pint --test

   # Frontend lint & build
   npm run lint
   npm run build
   ```

## Coding & Design Standards

- **PHP**: Follow Laravel Pint (Laravel preset (`pint.json`)) and maintain PHPStan Level 5 compliance with zero errors.
- **UI**: Preserve the **Architectural Hairline-Canvas** design system (`--ev-*` CSS variables in `resources/css/app.css`), self-hosted `JetBrainsMono Nerd Font`, Light/Dark theme parity, and WCAG 2.2 AA contrast. Do not introduce external CDN fonts or placeholder media URLs.
- **Database Compatibility**: Keep queries database-agnostic across SQLite, MySQL, and PostgreSQL.
- **Documentation**: Update `README.md`, `docs/index.html`, and the relevant `docs/*.md` guide whenever adding or changing routes, commands, roles, or configuration options.

## Pull Requests

- Target the `main` branch.
- Summarize the problem, solution, and verification steps in the PR description.
- All GitHub Actions CI checks must pass before merging.
