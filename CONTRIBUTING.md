# Contributing

Thanks for contributing to CodeIgniter Food Truck Marketplace.

## Project Scope

This repository is an educational university project released as open source so people can learn from it, improve it, and use it as a reference. It is not positioned as production-ready software.

Contributions should optimize for:

- Clarity
- Reproducibility
- Small, reviewable changes
- Preserving the full demo flow

## Before You Start

1. Read [README.md](README.md)
2. Read [SECURITY.md](SECURITY.md)
3. Run the project locally with Docker
4. Keep changes scoped to the problem you are solving

## Local Setup

From `webprogr_project/`:

```bash
docker compose up -d --build
```

Application URL:

```text
http://localhost:8081/
```

## Resetting Demo State

If your local demo data becomes messy, reset it:

PowerShell:

```powershell
./webprogr_project/scripts/reset-demo.ps1
```

POSIX shell:

```bash
./webprogr_project/scripts/reset-demo.sh
```

## Development Expectations

- Keep changes compatible with the current CodeIgniter structure
- Avoid unrelated refactors in the same PR
- Do not commit runtime data from `webprogr_project/.docker-data/`
- Do not commit secrets, tokens, or local machine paths
- Keep educational value in mind when renaming, documenting, or restructuring features

## Verification

Before opening a pull request, run:

```powershell
powershell -ExecutionPolicy Bypass -File .\webprogr_project\scripts\smoke\full-demo.ps1
```

This checks the main demo flows, docs, and key pages.

## Pull Requests

Good pull requests usually:

- Explain what changed
- Explain why it changed
- Describe any user-visible behavior differences
- Mention any limitations or follow-up work

If your change affects setup, docs, or user-facing flows, update the relevant documentation in the same PR.
