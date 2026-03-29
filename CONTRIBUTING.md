# Contributing to Eventra

First off, thank you for considering contributing to Eventra! It's people like you that make this project better for everyone.

## Code of Conduct

Help us keep Eventra open and inclusive. Please read and follow our [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Our Development Process

1.  **Fork the repository** to your own account.
2.  **Create a new branch** for your feature or bug fix (`git checkout -b feature/your-feature-name`).
3.  **Implement your changes** and add any necessary tests.
4.  **Ensure your code follows our standards**:
    *   Run `composer pint` to fix code style issues.
    *   Run `composer analyze` to ensure static analysis passes.
    *   Run `php artisan test` to confirm all tests pass.
5.  **Commit your changes** using [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) (`feat: add new event category`, `fix: resolve 500 error on registration`).
6.  **Push to your fork** and submit a **Pull Request** against the `develop` branch of the main repository.

## Standards & Tooling

We use the following tools to maintain code quality:

-   **Laravel Pint**: For PHP code style.
-   **PHPStan**: For static analysis.
-   **Pest**: For unit and feature testing.
-   **Pre-commit Hooks**: We use [pre-commit](https://pre-commit.com/) to automatically run linting and tests before every commit.

## Pull Request Guidelines

-   The PR title should follow Conventional Commits.
-   Provide a clear description of the changes and the problem they solve.
-   Include any relevant issue numbers (e.g., `Fixes #123`).
-   Ensure all CI checks pass on GitHub Actions.

Thank you again for your contribution!
