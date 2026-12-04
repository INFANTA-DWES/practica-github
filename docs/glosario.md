# Glosario básico de Git y GitHub

## 1. Conceptos básicos

- **Git:** Sistema de control de versiones que permite registrar y gestionar los cambios de un proyecto.
- **GitHub:** Plataforma online que permite alojar repositorios Git y colaborar con otros desarrolladores.
- **Repositorio:** Espacio donde se almacena un proyecto y su historial de cambios.
- **Commit:** Registro de un conjunto de cambios realizados en el proyecto.
- **Branch (rama):** Línea de trabajo independiente dentro de un repositorio.
- **Merge:** Acción de unir los cambios de una rama con otra.
- **Clone:** Copia local de un repositorio remoto.
- **Fork:** Copia de un repositorio de GitHub dentro de otra cuenta.
- **Pull Request (PR):** Solicitud para revisar e integrar los cambios de una rama en otra.
- **Conflicto:** Situación en la que Git no puede combinar automáticamente determinados cambios.
- **Remote:** Referencia a un repositorio remoto, normalmente alojado en GitHub.
- **HEAD:** Referencia que indica el commit en el que estamos situados actualmente.
- **Staging Area:** Área donde se preparan los cambios antes de realizar un commit.
- **Working Directory:** Directorio de trabajo donde modificamos los archivos del proyecto.

## 2. Comandos básicos de Git

| Comando | Función |
|---|---|
| `git init` | Inicializa un repositorio Git. |
| `git clone URL` | Clona un repositorio remoto. |
| `git status` | Muestra el estado actual del repositorio. |
| `git add .` | Añade todos los cambios al área de preparación. |
| `git add archivo` | Añade un archivo concreto al área de preparación. |
| `git commit -m "mensaje"` | Guarda los cambios preparados en un commit. |
| `git log` | Muestra el historial de commits. |
| `git diff` | Muestra las diferencias entre cambios. |

## 3. Comandos para trabajar con ramas

| Comando | Función |
|---|---|
| `git branch` | Muestra las ramas existentes. |
| `git branch nombre` | Crea una rama nueva. |
| `git switch nombre` | Cambia a una rama existente. |
| `git switch -c nombre` | Crea una rama y cambia a ella. |
| `git merge nombre` | Fusiona una rama con la rama actual. |
| `git branch -d nombre` | Elimina una rama