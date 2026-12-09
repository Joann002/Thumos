# Contributing to Thumos

Thank you for your interest in contributing to Thumos!

## Development Setup

1. Clone the repository
```bash
git clone https://github.com/Joann002/Thumos.git
cd Thumos
```

2. Install dependencies
```bash
composer install
npm install
```

3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Run migrations
```bash
php artisan migrate --seed
```

5. Build assets
```bash
npm run dev
```

## Coding Standards

- Follow PSR-12 coding standards for PHP
- Use ESLint configuration for JavaScript/Vue
- Write tests for new features
- Keep commits atomic and descriptive

## Pull Request Process

1. Create a feature branch from `main`
2. Make your changes
3. Write/update tests
4. Ensure all tests pass
5. Submit a pull request

## Commit Message Format

Use conventional commits:
- `feat:` New feature
- `fix:` Bug fix
- `docs:` Documentation changes
- `test:` Test changes
- `refactor:` Code refactoring
- `style:` Code style changes
- `chore:` Build/tooling changes
