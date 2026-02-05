.PHONY: up install start down logs reset

up:
	docker compose up -d db wordpress

install:
	docker compose --profile setup run --rm bootstrap

start: up install

down:
	docker compose down

logs:
	docker compose logs -f wordpress

reset:
	docker compose down -v
