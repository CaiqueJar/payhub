# PayHub
![CI](https://github.com/CaiqueJar/payhub/actions/workflows/ci.yml/badge.svg)

PayHub - payment hub and ERP integration (work in progress)

## Running locally

### Requirements

- Docker and Docker Compose
- make

### Setup

```bash
git clone https://github.com/CaiqueJar/payhub.git
cd payhub
cp .env.example .env
make up
make install
make migrate
```

The app will be available at http://localhost:8080.

### Useful commands

| Command        | Description                                   |
|----------------|-----------------------------------------------|
| `make install` | Install dependencies and generate the app key |
| `make up`      | Start all containers                          |
| `make down`    | Stop all containers                           |
| `make sh`      | Open a shell inside the app container         |
| `make logs`    | Follow the logs of all containers             |
| `make migrate` | Run database migrations                       |
| `make fresh`   | Drop all tables, re-run migrations and seed   |
| `make test`    | Run the test suite                            |
| `make lint`    | Check code style with Pint                    |
| `make stan`    | Run static analysis with Larastan             |