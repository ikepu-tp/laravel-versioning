# WSL上のUID/GIDをコンテナに引き継ぐ(ファイル権限ずれ防止)
export UID := $(shell id -u)
export GID := $(shell id -g)

DC  = docker compose
RUN = $(DC) run --rm app

.PHONY: help build up down shell install update test serve css php82 php83 php84 clean
help: ## コマンド一覧
	@grep -E '^[a-zA-Z0-9_-]+:.*## ' $(MAKEFILE_LIST) | awk -F':.*## ' '{printf "  %-10s %s\n", $$1, $$2}'

build: ## イメージをビルド
	$(DC) build
up: ## コンテナ起動(Dev Containers用)
	$(DC) up -d
down: ## コンテナ停止
	$(DC) down
shell: ## コンテナ内でbashを開く
	$(RUN) bash
install: ## composer install
	$(RUN) composer install
update: ## composer update
	$(RUN) composer update
test: ## テスト実行(テスト導入後に有効)
	$(RUN) composer test
serve: up ## 開発用アプリ起動 → http://localhost:8000/version
	$(DC) exec app composer serve
php82 php83 php84: ## PHPバージョン切替でシェル: make php82
	PHP_VERSION=$(patsubst php8%,8.%,$@) $(DC) build && PHP_VERSION=$(patsubst php8%,8.%,$@) $(RUN) bash
css: ## src/resources/css/versioning.css を再生成(Node無ければDockerで実行)
	@if command -v npx >/dev/null 2>&1; then \
		npx --yes tailwindcss@3 -c tailwind.config.js -i build/tailwind.css -o src/resources/css/versioning.css --minify; \
	else \
		echo "npx not found: building with Docker (node:22-alpine)"; \
		docker run --rm -u $(UID):$(GID) -e HOME=/tmp -v "$(CURDIR)":/app -w /app node:22-alpine \
			npx --yes tailwindcss@3 -c tailwind.config.js -i build/tailwind.css -o src/resources/css/versioning.css --minify; \
	fi
clean: ## コンテナ・ボリューム削除
	$(DC) down -v
