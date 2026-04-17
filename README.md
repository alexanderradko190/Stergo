# Stergo UTM Data (CakePHP 2)

---

## Инструкция по запуску приложения

### 1) Клонировать проект

```bash
git clone https://github.com/alexanderradko190/stergo.git
cd stergo
```

### 2) Создать `.env` файл

```bash
cp .env.example .env
```

По умолчанию в `.env` уже есть значения для подключения к бд:

```env
DB_HOST=db
DB_PORT=3306
DB_NAME=utm_app
DB_USER=cake
DB_PASS=cake
DB_ROOT_PASS=root
```

### 3) Поднять контейнеры

```bash
docker compose up -d --build
```

### 4) Установить зависимости

```bash
docker compose exec app composer install
```

### 5) Подготовить кэш/логи CakePHP 2

```bash
docker compose exec app bash -lc "mkdir -p app/tmp/cache/models app/tmp/cache/persistent app/tmp/logs && chmod -R 777 app/tmp"
```

### 6) Запустить миграции

```bash
docker compose exec app composer migrate
```

### 7) Запустить сидер для тестовых данных

```bash
docker compose exec app composer seed
```

### 8) Приложение доступно по ссылке

(http://localhost:8080/statistics/utm/list)