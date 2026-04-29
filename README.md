# CodeIgniter Food Truck Marketplace

CodeIgniter Food Truck Marketplace is an open-source academic demo for a multi-role food ordering marketplace built with CodeIgniter and MySQL.

![Repository card](assets/repo-card.svg)

## License

This repository is released under the [MIT License](LICENSE). You are free to use, study, modify, and redistribute it.

## Educational Status

This project started as a university Web Development course project. It is intentionally shared in imperfect form so other students and developers can learn from a full, non-trivial CodeIgniter codebase with Docker-based local setup.

## Project layout

- `webprogr_project/` contains the Docker runtime, CodeIgniter app, seed data, and local helper scripts.
- The demo keeps its seeded content strategy intact by mounting resettable runtime state into `webprogr_project/.docker-data/` while preserving the checked-in seed sources.

## Run locally with Docker

From `webprogr_project/`, start the demo with:

```bash
docker compose up -d --build
```

After the containers are healthy, open `http://localhost:8081/`.

## Reset demo data

Use the reset helpers when you want to wipe the local Docker state and restart from the seeded baseline.

PowerShell:

```powershell
./scripts/reset-demo.ps1
```

POSIX shell:

```sh
./scripts/reset-demo.sh
```

Both scripts stop the current stack, remove `webprogr_project/.docker-data`, and run `docker compose up -d --build` again from `webprogr_project/`.

## Contributing

Contributions are welcome. Before opening a pull request, read:

- [CONTRIBUTING.md](CONTRIBUTING.md)
- [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md)
- [SECURITY.md](SECURITY.md)

The repository includes issue templates, a pull request template, and a smoke-test workflow to keep changes safer and easier to review.
