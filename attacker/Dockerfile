FROM debian:12-slim

RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        openssh-client sshpass proxychains4 nmap netcat-openbsd curl wget ca-certificates \
        iproute2 iputils-ping dnsutils less vim-tiny python3 && \
    rm -rf /var/lib/apt/lists/*

# chisel (SOCKS pivot) - vendored for offline build (linux/amd64 image)
COPY vendor/chisel_1.9.1_linux_amd64.gz /tmp/chisel.gz
RUN gunzip -c /tmp/chisel.gz > /usr/local/bin/chisel && \
    chmod +x /usr/local/bin/chisel && \
    rm -f /tmp/chisel.gz

# point proxychains at chisel's SOCKS (port 1080)
RUN sed -i 's/^socks4.*/socks5 127.0.0.1 1080/' /etc/proxychains4.conf

CMD ["sleep", "infinity"]
