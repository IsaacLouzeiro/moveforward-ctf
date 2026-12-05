# Running MoveForward fully offline

The external dependencies (the **chisel** binary and the **`redismodule.h`**
header) are already **vendored** in the repo, so `docker compose build` **does
not download anything from GitHub**. Even so, the first build needs internet to:

- pull the **base images** (`php:8.2-apache`, `debian:12-slim`);
- install packages via **`apt`**.

Once built, **bringing it up and playing is 100% offline**. If you need to move
the lab to a machine with **no internet at all** (a classroom, an air-gapped
environment), export the already-built images and carry the tarball over.

## 1. On a machine WITH internet — build and export

```bash
docker compose build
```

```bash
docker save \
  moveforward-web01 \
  moveforward-app02 \
  moveforward-db03 \
  moveforward-attacker \
  -o moveforward-images.tar
```

> Image names follow the `<project-name>-<service>` pattern, and the project name
> is `moveforward` (set in `docker-compose.yml`). Check with
> `docker compose images` if needed.

Carry over to the other machine **the `moveforward-images.tar` tarball + this
repo folder** (so you have the `docker-compose.yml` and `reset.sh`).

## 2. On the OFFLINE machine — load and bring up

```bash
docker load -i moveforward-images.tar
```

```bash
docker compose up -d
```

Since the images already exist locally, Compose **won't try to build or download
anything**. Hop onto the attacker and play as usual:

```bash
docker compose exec attacker bash
```

## Tip

For a smaller tarball, compress it:

```bash
docker save moveforward-web01 moveforward-app02 moveforward-db03 moveforward-attacker | gzip > moveforward-images.tar.gz
# on the offline machine:
gunzip -c moveforward-images.tar.gz | docker load
```
