FROM debian:12-slim

RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        openssh-server openssh-client redis-server \
        build-essential curl wget ca-certificates \
        iproute2 iputils-ping netcat-openbsd python3 && \
    rm -rf /var/lib/apt/lists/*

# dbadmin foothold (creds leaked in app02:/root/NOTES.txt)
RUN useradd -m -s /bin/bash dbadmin && \
    echo 'dbadmin:R3dis!backup#2023' | chpasswd && \
    mkdir -p /run/sshd && \
    sed -i 's/#\?PasswordAuthentication.*/PasswordAuthentication yes/' /etc/ssh/sshd_config && \
    sed -i 's/#\?AllowTcpForwarding.*/AllowTcpForwarding yes/' /etc/ssh/sshd_config && \
    echo 'PermitRootLogin no' >> /etc/ssh/sshd_config

# user flag: proof of foothold on db03 (readable as 'dbadmin', creds leaked in app02:/root/NOTES.txt)
RUN echo 'CTF{foothold_db03_leaked_creds}' > /home/dbadmin/user.txt && \
    chown dbadmin:dbadmin /home/dbadmin/user.txt && \
    chmod 600 /home/dbadmin/user.txt

# root flag (root-only). Reaching it REQUIRES the Redis RCE (runs as root).
RUN echo 'CTF{redis_m0dule_load_rce_as_r00t}' > /root/root.txt && \
    chmod 600 /root/root.txt

# ----------------------------------------------------------------------------
# PRIVILEGE ESCALATION VECTOR: Redis on 127.0.0.1:6379, no auth, RUNNING AS ROOT.
# Loopback only -> you must first land on db03 (dbadmin via the tunnel chain).
# As dbadmin you load a malicious module into the root-owned Redis and get
# command execution as root (system.exec). The module source + gcc are on the
# box so you compile it on the spot (redismodule.h is pinned to Redis 7.0.15).
# ----------------------------------------------------------------------------
COPY src/redis-ctf.conf /etc/redis/redis-ctf.conf
COPY src/start.sh /start.sh
RUN chmod +x /start.sh

# ship the module source so the player can build it in place (redismodule.h is
# vendored, pinned to Redis 7.0.15, so the build needs no internet).
RUN mkdir -p /home/dbadmin/redis-rce
COPY src/module.c src/Makefile src/redismodule.h /home/dbadmin/redis-rce/
RUN chown -R dbadmin:dbadmin /home/dbadmin/redis-rce

EXPOSE 22
CMD ["/start.sh"]
