# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2026-12-19

Project foundation: code standards, Docker environment and continuous integration.

### Added
- Laravel application skeleton
- PHPUnit as the test framework
- Laravel Pint with the laravel preset
- Larastan (PHPStan) at level 6
- Docker Compose environment with PHP 8.4 FPM, Nginx, PostgreSQL 17, Redis 7 and a queue worker
- Makefile with shortcuts for common development commands
- Composer scripts for linting (`lint`) and static analysis (`stan`)
- Infrastructure tests for the PostgreSQL and Redis connections
- Local setup instructions in the README
- GitHub Actions CI running lint, static analysis and tests with a minimum coverage of 80%

### Changed
- Default database from SQLite to PostgreSQL
- Default cache store and queue connection from database to Redis
- Tests now run against a dedicated PostgreSQL database (`payhub_test`) instead of in-memory SQLite
