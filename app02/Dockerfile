FROM debian:12-slim

RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        openssh-server iproute2 iputils-ping netcat-openbsd curl wget redis-tools python3 && \
    rm -rf /var/lib/apt/lists/*

# User 'deploy' with the password leaked on web01
RUN useradd -m -s /bin/bash deploy && \
    echo 'deploy:Deploy@2023!infra' | chpasswd

# sshd: listens on 2222 (NOT 22) so the attacker has to discover it through
# the pivot (scan via chisel/ligolo), plus password auth + port forwarding.
RUN mkdir -p /run/sshd && \
    sed -i 's/#\?PasswordAuthentication.*/PasswordAuthentication yes/' /etc/ssh/sshd_config && \
    sed -i 's/#\?AllowTcpForwarding.*/AllowTcpForwarding yes/' /etc/ssh/sshd_config && \
    sed -i 's/#\?GatewayPorts.*/GatewayPorts yes/' /etc/ssh/sshd_config && \
    echo 'PermitRootLogin no' >> /etc/ssh/sshd_config && \
    echo 'Port 2222' >> /etc/ssh/sshd_config

# user flag: proof of lateral movement / foothold onto app02 (readable as 'deploy')
RUN echo 'CTF{lateral_movement_reused_creds}' > /home/deploy/user.txt && \
    chown deploy:deploy /home/deploy/user.txt && \
    chmod 600 /home/deploy/user.txt

# ----------------------------------------------------------------------------
# PRIVILEGE ESCALATION (GTFOBins, SUID): /bin/bash has the SUID bit set.
# Classic path -> bash -p  => effective uid 0. The db03 hints live in /root,
# so you must become root to read them.
# ----------------------------------------------------------------------------
RUN chmod u+s /bin/bash

# root flag in /root (root-only). Reachable only after the SUID bash privesc.
RUN echo 'CTF{r00t_via_suid_bash_gtf0b1ns}' > /root/root.txt && \
    chmod 600 /root/root.txt

# NOTES in /root (root-only). Terse on purpose.
RUN printf '%s\n' \
    'db03.restricted' \
    'dbadmin : R3dis!backup#2023' \
    'local redis :6379' \
    > /root/NOTES.txt && \
    chmod 600 /root/NOTES.txt

EXPOSE 2222
CMD ["/usr/sbin/sshd", "-D", "-e"]
