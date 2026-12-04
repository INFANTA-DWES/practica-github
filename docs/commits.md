# Comandos básicos de Git

## 1. git status
El comando `git status`sirve para consultar el estados actual del repositorio. Permite saber qué archivos se han modificado, cuáles son nuevos y cuáles están preparados para realizar un commit.

**Ejemplo:**
```bash
git status
```
Muestra los archivos que tienen cambios y si están preparados para guardarse en un commit.

## 2. git add
El comando `git add` sirve para añadir los cambios de los archivos al área de preparación (staging area). De esta forma, seleccionamos qué modificaciones queremos incluir en el próximo commit.

**Ejemplo:**

```bash
git add docs/commits.md
```


Añade únicamente el archivo `commits.md` al área de preparación.

También podemos añadir todos los archivos modificados con:


```bash
git add .
```

## 3. git commit
El comando `git commit` sirve para guardar los cambios qque hemos preparado anteriormente en el historial del repositorio. Cada commit incluye un mensaje que describe las modificaciones realizadas.

**Ejemplo:**

```bash
git commit -m "docs: documentar comandos básicos de Git"
```
Guarda los cambios preparados con un mensaje descriptivo que explica qué se ha realizado.