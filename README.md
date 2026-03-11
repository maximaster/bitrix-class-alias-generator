# Генератор алиасов классов Битрикса

Генерирует файл алиасов классов для новых версий ядра Битрикса для нормальной работы в IDE/LSP.

## Использование

### Установка в проект через Composer

```bash
composer require --dev maximaster/bitrix-class-alias-generator
./vendor/bin/bitrix-class-alias-generator --help
```

### Через Docker

```bash
docker pull ghcr.io/maximaster/bitrix-class-alias-generator:latest
```

## Примеры запуска

### CLI через Composer

```bash
./vendor/bin/bitrix-class-alias-generator \
  --document-root $(pwd)/htdocs \
  --module main \
  --output $(pwd)/var/stubs
```

### Docker с модулями

```bash
docker run --rm -u $(id -u):$(id -g) -v $(pwd):$(pwd) \
  ghcr.io/maximaster/bitrix-class-alias-generator:latest \
  --document-root $(pwd)/htdocs \
  --module main \
  --output $(pwd)/var/stubs
```

### Docker с прямым указанием путей к файлам

```bash
docker run --rm -u $(id -u):$(id -g) -v $(pwd):$(pwd) \
  ghcr.io/maximaster/bitrix-class-alias-generator:latest \
  --document-root $(pwd)/htdocs \
  --alias-path $(pwd)/htdocs/bitrix/modules/main/include/compatibility.php \
  --output $(pwd)/var/stubs
```

## Аргументы

- `--module <name>` - Имя модуля Битрикс для поиска файла алиасов (повторяемая опция)
- `--alias-path <path>` - Прямой путь к файлу с алиасами (повторяемая опция)
- `--output <path>` - Директория для сохранения сгенерированного файла
- `--document-root <path>` - Корневая директория проекта для поиска модулей
- `--help`, `-h` - Показать справку
