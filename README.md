# MoveForward — CTF de Pivoting & Port Forward (local, via Docker)

**MoveForward** é um CTF gratuito e 100% local para treinar **pivoting**
(movimentação lateral entre máquinas comprometidas) e **port forwarding**
(trazer para você um serviço que só escuta no loopback de outra máquina) —
os assuntos que mais dão nó na cabeça em labs como o Dante (HackTheBox).

Tudo roda em containers Docker com **redes segmentadas**, então para chegar na
última máquina você é obrigado a fazer um **double pivot** de verdade.

> ⚠️ Lab didático e **intencionalmente vulnerável**. As vulnerabilidades, senhas
> e misconfigs são propositais. Rode **apenas localmente**, na sua máquina.

---

## Topologia

```
                 rede: dmz            rede: internal        rede: restricted
                (tem internet)        (internal: true)      (internal: true)

  [attacker] ───────┐
                    ├──► [web01] ─────────┐
                    │   RCE (www-data)    ├──► [app02] ────────┐
                    │   user + root       │   SSH :2222(deploy)├──► [db03]
                    │                     │   user + root      │   SSH (dbadmin)
                    │                     │                    │   Redis 127.0.0.1:6379 (root)
                    └─────────────────────┘                    │   user + root
```

Regras de rede (é isso que força o pivoting):

- O **attacker** só enxerga a `dmz` → só alcança o **web01**.
- **app02** só existe na `internal` → invisível para o attacker (pivote pelo web01).
  O `sshd` está na **porta 2222**, não na 22 — tem que descobrir varrendo pelo túnel.
- **db03** só existe na `restricted` → só o **app02** o enxerga (encadeie túneis SSH).
- No db03 roda um **Redis em `127.0.0.1:6379`, sem senha e como root** → vetor de
  **RCE via module load** (`system.exec`) para virar root. O fonte do módulo + `gcc`
  já estão no db03 (`~/redis-rce/`), é só compilar na hora.

---

## Flags

Cada máquina tem **duas flags**, uma para cada fase do ataque — padrão
`user.txt` (foothold, usuário sem privilégio) e `root.txt` (pós-privesc). **6 no total:**

| # | Flag                          | Como se pega                                             |
|---|-------------------------------|----------------------------------------------------------|
| 1 | web01 `/var/www/user.txt`     | RCE no formulário web (foothold como `www-data`)         |
| 2 | web01 `/root/root.txt`        | privesc via `sudo find` (GTFOBins)                       |
| 3 | app02 `/home/deploy/user.txt` | SSH :2222 com creds reusadas (movimentação lateral)      |
| 4 | app02 `/root/root.txt`        | privesc via SUID `bash` (GTFOBins)                       |
| 5 | db03 `/home/dbadmin/user.txt` | SSH com creds vazadas no `/root` do app02 (foothold)     |
| 6 | db03 `/root/root.txt`         | RCE a root via Redis module load no loopback (final)     |

---

## Pré-requisitos

- **Docker** + **Docker Compose v2** (o mais fácil é o **Docker Desktop**).
- Arquitetura: as imagens são fixadas em **linux/amd64** (rodam em Apple Silicon
  via emulação, sem precisar mexer em nada).

### Roda offline?

Sim — com uma ressalva honesta:

- As dependências "problemáticas" (o binário **chisel** e o header
  **`redismodule.h`**) já vêm **vendorizadas no repositório**, então o build
  **não** baixa nada do GitHub.
- O **primeiro `docker compose build`** ainda precisa de internet para puxar as
  **imagens base** (`php:8.2-apache`, `debian:12-slim`) e os pacotes `apt`.
- Depois de buildado, **subir e jogar o CTF é 100% offline**.
- Para distribuir/rodar **sem internet nenhuma**, builde uma vez e exporte as
  imagens com `docker save` (veja [OFFLINE.md](OFFLINE.md)).

---

## Como subir

1. Abra o **Docker Desktop** e espere iniciar.
2. Na raiz do projeto (`moveforward-ctf/`):

```bash
docker compose build
```

```bash
docker compose up -d
```

3. Entre na máquina do atacante:

```bash
docker compose exec attacker bash
```

A partir daí você só fala com o `web01`. O resto é com você. 🚩

O web também fica acessível do seu host em http://localhost:8080 (só o web01).

---

## Resetar (sem perder as máquinas)

Para zerar **tudo que o atacante fez** (arquivos soltos, `chisel` rodando,
módulo carregado no Redis, processos) e voltar ao estado de fábrica, **sem**
perder as flags/vulns:

```bash
./reset.sh
```

Para resetar **e** rebuildar as imagens do zero:

```bash
./reset.sh --build
```

> Depois de resetar, o pivot do atacante cai (o `chisel` morre junto) — é só
> ressubir o túnel.

---

## Solução (SPOILER)

A solução completa, passo a passo (RCE → double pivot → privescs → Redis RCE),
está em **[WRITEUP.md](WRITEUP.md)**. Abra só se quiser os spoilers. 🙈

---

## Créditos

Feito por **louzeir0x**. Se curtir, deixa uma ⭐ no repo e manda ver no pivoting!
