# Rodando o MoveForward 100% offline

As dependências externas (o binário **chisel** e o header **`redismodule.h`**)
já estão **vendorizadas** no repositório, então o `docker compose build` **não
baixa nada do GitHub**. Mesmo assim, o primeiro build precisa de internet para:

- puxar as **imagens base** (`php:8.2-apache`, `debian:12-slim`);
- instalar os pacotes via **`apt`**.

Depois de buildado, **subir e jogar é 100% offline**. Se você precisa levar o
lab para uma máquina **sem internet nenhuma** (sala de aula, ambiente isolado),
exporte as imagens já prontas e leve o tarball.

## 1. Em uma máquina COM internet — builde e exporte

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

> Os nomes das imagens seguem o padrão `<nome-do-projeto>-<serviço>`, e o nome
> do projeto é `moveforward` (definido em `docker-compose.yml`). Confira com
> `docker compose images` se precisar.

Leve para a outra máquina **o tarball `moveforward-images.tar` + esta pasta do
repositório** (para ter o `docker-compose.yml` e o `reset.sh`).

## 2. Na máquina OFFLINE — importe e suba

```bash
docker load -i moveforward-images.tar
```

```bash
docker compose up -d
```

Como as imagens já existem localmente, o Compose **não tenta buildar nem baixar
nada**. Entre no atacante e jogue normalmente:

```bash
docker compose exec attacker bash
```

## Dica

Para um tarball menor, dá para comprimir:

```bash
docker save moveforward-web01 moveforward-app02 moveforward-db03 moveforward-attacker | gzip > moveforward-images.tar.gz
# na máquina offline:
gunzip -c moveforward-images.tar.gz | docker load
```
