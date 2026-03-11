# Генератор алиасов классов Битрикса

Генерирует файл алиасов классов для новых версий ядра Битрикса для нормальной работы в IDE/LSP.

## Сборка

```bash
docker build -t bitrix-aliases:1.0.0 .
```

## Примеры запуска

### Использование с модулями

```bash
docker run --rm -u $(id -u):$(id -g) -v $(pwd):$(pwd) bitrix-aliases:1.0.0 \
  --document-root $(pwd)/htdocs \
  --module main \
  --output $(pwd)/var/stubs
```

### Прямое указание путей к файлам

```bash
docker run --rm -u $(id -u):$(id -g) -v $(pwd):$(pwd) bitrix-aliases:1.0.0 \
  --document-root $(pwd)/htdocs \
  --alias-path $(pwd)/htdocs/bitrix/modules/main/include/compatibility.php \
  --output $(pwd)/var/stubs
```

## Аргументы

| Аргумент | Описание | Повторяется |
|----------|----------|-------------|
| `--module <name>` | Имя модуля Битрикс для поиска файла алиасов | Да |
| `--alias-path <path>` | Прямой путь к файлу с алиасами | Да |
| `--output <path>` | Директория для сохранения сгенерированного файла | Нет |
| `--document-root <path>` | Корневая директория проекта для поиска модулей | Нет |
| `--help`, `-h` | Показать справку | Нет |
