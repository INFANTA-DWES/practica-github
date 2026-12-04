# Ramas en Git: crear y volver a `main`

## Lo esencial

Una **rama** es una línea de trabajo independiente dentro del repositorio.
Permite hacer cambios sin tocar la rama principal (`main`).

- `git switch -c <nombre>` crea una rama nueva y te cambia a ella.
- `git switch main` te devuelve a la rama principal.

## ¿Qué significa `-c`?

`-c` viene de *create* (crear). Sin `-c`, `git switch` solo cambia a una rama que ya existe.

| Comando | Qué hace |
|---|---|
| `git switch -c PG-5/Doc-crear-una-rama` | Crea la rama y cambia a ella |
| `git switch PG-5/Doc-crear-una-rama` | Cambia a una rama que ya existe |
| `git switch main` | Vuelve a la rama principal |

## Ver en qué rama estoy

```bash
git branch
```

```text
* main
  PG-5/Doc-crear-una-rama
```

El asterisco `*` marca la rama activa.

## Crear una rama

```bash
git switch -c PG-5/Doc-crear-una-rama
```

Salida:

```text
Switched to a new branch 'PG-5/Doc-crear-una-rama'
```

## Volver a la rama principal

```bash
git switch main
```

Salida:

```text
Switched to branch 'main'
```

Los archivos de la carpeta cambian al estado de `main`.
El trabajo de la otra rama no se pierde: sigue guardado en ella.

## Ejemplo completo

```bash
# 1. Comprobar la rama actual
git branch

# 2. Crear la rama de trabajo
git switch -c PG-5/Doc-crear-una-rama

# 3. Guardar los cambios
git add docs/ramas.md
git commit -m "Añade documentación sobre cómo crear ramas"

# 4. Volver a main
git switch main
```

## Errores frecuentes

- **`a branch named 'X' already exists`**: la rama ya existe. Usa `git switch X` sin `-c`.
- **No deja cambiar de rama**: hay cambios sin guardar. Haz `git commit` antes de cambiar.
- **La rama sale desde otra rama**: cambia antes a `main` con `git switch main`.

## Resumen

1. `git switch -c nombre` → crea la rama y entra en ella.
2. `git branch` → comprueba dónde estás.
3. `git switch main` → vuelve a la principal.