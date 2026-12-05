FROM php:8.2-apache

# Tools available inside the DMZ box (ssh client for the pivot, python for a
# proper shell, sudo for the privesc vector, etc.)
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        iproute2 iputils-ping openssh-client netcat-openbsd curl wget python3 sudo && \
    rm -rf /var/lib/apt/lists/*

# chisel pre-staged (vendored for offline build; player uses it via RCE to pivot
# into the internal net). Images are linux/amd64, so the amd64 build is shipped.
COPY vendor/chisel_1.9.1_linux_amd64.gz /tmp/chisel.gz
RUN gunzip -c /tmp/chisel.gz > /usr/local/bin/chisel && \
    chmod +x /usr/local/bin/chisel && \
    rm -f /tmp/chisel.gz

# Vulnerable web app
COPY src/index.php /var/www/html/index.php
COPY src/.config/db.php /var/www/html/.config/db.php
# shell history left behind by the web user (hint: sudo -l)
COPY src/.bash_history /var/www/.bash_history

# ----------------------------------------------------------------------------
# PRIVILEGE ESCALATION (GTFOBins): the web user may run /usr/bin/find as root
# with NO password. Classic path -> sudo find . -exec /bin/sh \;  => root.
# ----------------------------------------------------------------------------
RUN echo 'www-data ALL=(ALL) NOPASSWD: /usr/bin/find' > /etc/sudoers.d/90-backup-job && \
    chmod 440 /etc/sudoers.d/90-backup-job

# user flag: proof of the RCE foothold (readable by www-data, the web user).
# /var/www is www-data's home dir -> the "user" flag of this box.
RUN echo 'CTF{rce_foothold_as_www_data}' > /var/www/user.txt && \
    chown www-data:www-data /var/www/user.txt && \
    chmod 600 /var/www/user.txt

# root flag in /root (root-only). Reachable only after the privesc.
RUN echo 'CTF{r00t_via_sudo_find_gtf0b1ns}' > /root/root.txt && \
    chmod 600 /root/root.txt

# jump-host creds live in root's vault (root-only, 600). Different theme: an "admin vault".
RUN mkdir -p /root/vault && \
    printf '%s\n' \
    '############################################################' \
    '#        CLASSIFIED  --  ADMIN CREDENTIAL VAULT            #' \
    '#        host: web01   (do not exfiltrate)                 #' \
    '############################################################' \
    '' \
    '[jump-host: app02 internal API]' \
    'host = app02.internal' \
    'user = deploy' \
    'pass = Deploy@2023!infra' \
    '' \
    'note = db03 only listens on localhost. Tunnel through app02.' \
    > /root/vault/credentials.txt && \
    chmod 700 /root/vault && \
    chmod 600 /root/vault/credentials.txt

# web-user readable bits
RUN chmod 644 /var/www/html/.config/db.php && \
    chown www-data:www-data /var/www/html/.config/db.php /var/www/.bash_history

EXPOSE 80
