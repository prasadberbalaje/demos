.PHONY: up down destroy logs setup wp sh

up:
	docker compose up -d

logs:
	docker compose logs -f wordpress

setup:
	bash scripts/wp-setup.sh

wp:
	# Usage: make wp args="plugin list"
	docker compose run --rm wpcli $(args)

sh:
	docker compose exec wordpress bash

down:
	docker compose down

destroy:
	docker compose down -v || true
	rm -rf wordpress/* || true
