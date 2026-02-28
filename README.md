# FocusOS MVP (PHP Vanilla)

Sistema anti-procrastinacao gamificado, construido com PHP puro, Bootstrap e JavaScript vanilla.

## Stack

- PHP 8+
- SQLite (PDO)
- Bootstrap 5.3.8 (CDN)
- JavaScript vanilla

## Como rodar

1. Rode as migracoes:

```bash
php scripts/migrate.php
```

2. Inicie o servidor local:

```bash
php -S localhost:8000 -t public
```

3. Acesse:

`http://localhost:8000`

## Routes

- `/?r=/dashboard`
- `/?r=/tasks`
- `/?r=/focus`
- `/?r=/progress`
