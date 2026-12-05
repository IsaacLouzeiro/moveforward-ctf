# MoveForward — a local Pivoting & Port Forwarding CTF (Docker)

**MoveForward** is a free, fully local CTF to practice **pivoting** (lateral
movement across compromised machines) and **port forwarding** (bringing to you a
service that only listens on another machine's loopback) — the exact topics that
trip people up in labs like HackTheBox's Dante.

Everything runs in Docker containers with **segmented networks**, so reaching the
last machine forces you to perform a real **double pivot**.

> ⚠️ Educational, **intentionally vulnerable** lab. The vulnerabilities,
> passwords and misconfigurations are on purpose. Run it **locally only**, on
> your own machine.

---

## Topology

```
                 net: dmz             net: internal         net: restricted
                (has internet)        (internal: true)      (internal: true)

  [attacker] ───────┐
                    ├──► [web01] ─────────┐
                    │   RCE (www-data)    ├──► [app02] ────────┐
                    │   user + root       │   SSH :2222(deploy)├──► [db03]
                    │                     │   user + root      │   SSH (dbadmin)
                    │                     │                    │   Redis 127.0.0.1:6379 (root)
                    └─────────────────────┘                    │   user + root
```

Network rules (this is what forces the pivoting):

- The **attacker** only sees the `dmz` → can only reach **web01**.
- **app02** only exists on the `internal` net → invisible to the attacker (pivot
  through web01). Its `sshd` listens on **port 2222**, not 22 — you have to
  discover it by scanning through the tunnel.
- **db03** only exists on the `restricted` net → only **app02** can see it (chain
  SSH tunnels to reach it).
- db03 runs a **Redis on `127.0.0.1:6379`, with no auth and as root** → the vector
  is **RCE via module load** (`system.exec`) to become root. The module source and
  `gcc` are already on db03 (`~/redis-rce/`); you just compile it on the spot.

---

## Flags

Each machine has **two flags**, one per attack phase — the `user.txt` (foothold,
unprivileged user) and `root.txt` (post-privesc) convention. **6 in total:**

| # | Flag                          | How you get it                                          |
|---|-------------------------------|---------------------------------------------------------|
| 1 | web01 `/var/www/user.txt`     | RCE in the web form (foothold as `www-data`)            |
| 2 | web01 `/root/root.txt`        | privesc via `sudo find` (GTFOBins)                      |
| 3 | app02 `/home/deploy/user.txt` | SSH :2222 with reused creds (lateral movement)          |
| 4 | app02 `/root/root.txt`        | privesc via SUID `bash` (GTFOBins)                      |
| 5 | db03 `/home/dbadmin/user.txt` | SSH with creds leaked in app02's `/root` (foothold)     |
| 6 | db03 `/root/root.txt`         | RCE as root via Redis module load on loopback (final)   |

---

## Requirements

- **Docker** + **Docker Compose v2** (easiest is **Docker Desktop**).
- Architecture: the images are pinned to **linux/amd64** (they run on Apple
  Silicon via emulation, nothing to change).

### Does it run offline?

Yes — with one honest caveat:

- The "tricky" dependencies (the **chisel** binary and the **`redismodule.h`**
  header) are already **vendored in the repo**, so the build **does not** download
  anything from GitHub.
- The **first `docker compose build`** still needs internet to pull the **base
  images** (`php:8.2-apache`, `debian:12-slim`) and the `apt` packages.
- Once built, **bringing the CTF up and playing it is 100% offline**.
- To distribute/run with **no internet at all**, build once and export the images
  with `docker save` (see [OFFLINE.md](OFFLINE.md)).

---

## Getting started

1. Open **Docker Desktop** and wait for it to start.
2. From the project root (`moveforward-ctf/`):

```bash
docker compose build
```

```bash
docker compose up -d
```

3. Hop onto the attacker box:

```bash
docker compose exec attacker bash
```

From there you can only talk to `web01`. The rest is up to you. 🚩

The web app is also reachable from your host at http://localhost:8080 (web01 only).

---

## Reset (without losing the machines)

To wipe **everything the attacker did** (dropped files, running `chisel`, the
module loaded into Redis, extra processes) and go back to the factory state
**without** losing the flags/vulns:

```bash
./reset.sh
```

To reset **and** rebuild the images from scratch:

```bash
./reset.sh --build
```

> After a reset the attacker's pivot is gone (the `chisel` process dies with it) —
> just bring the tunnel back up.

---

## Solution (SPOILER)

The full, step-by-step solution (RCE → double pivot → privescs → Redis RCE) lives
in **[WRITEUP.md](WRITEUP.md)**. Open it only if you want spoilers. 🙈

---

## Credits

Built by **louzeir0x**. If you enjoy it, drop a ⭐ on the repo and go have fun
pivoting!
