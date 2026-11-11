SHELL := /bin/bash
COMPOSE := docker compose

.PHONY: help setup up run down clean logs ps attack build lint fmt test

help: ## このヘルプを表示
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN{FS=":.*?## "}{printf "  \033[36m%-10s\033[0m %s\n",$$1,$$2}'

setup: ## イメージをビルド/取得（初回準備）
	$(COMPOSE) build

up: ## 全箱＋攻撃箱を起動
	$(COMPOSE) up -d

run: up ## up のエイリアス（scaffold 規約）

down: ## 停止・片付け
	$(COMPOSE) down

clean: ## ボリュームも含めて片付け
	$(COMPOSE) down -v

logs: ## ログ追従
	$(COMPOSE) logs -f

ps: ## 稼働状況
	$(COMPOSE) ps

attack: ## 攻撃箱に入る
	$(COMPOSE) exec -u kali -w /home/kali attacker bash

build: ## 再ビルド
	$(COMPOSE) build

lint: ## compose / Dockerfile の静的チェック
	$(COMPOSE) config -q && echo "compose config OK"
	@command -v hadolint >/dev/null 2>&1 && find . -name Dockerfile -not -path './.git/*' -print0 | xargs -0 -r hadolint || echo "hadolint 未インストール(skip)"

fmt: ## （プレースホルダ）整形
	@echo "TODO: フォーマッタ未設定"

test: ## スモークテスト（compose 配線の検証）
	$(COMPOSE) config -q && echo "compose wiring OK"
